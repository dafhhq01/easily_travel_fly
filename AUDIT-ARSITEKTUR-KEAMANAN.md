# Audit Arsitektur, Logika, dan Keamanan Easily Travel Fly

**Tanggal audit:** 30 November 2026
**Target:** Easily Travel Fly (`laravel_core`)
**Pembanding:** Priangan Kilat Express (`/home/daffa/Documents/priangan-kilat-express-web-only`)

## 1. Ringkasan Eksekutif

Aplikasi sudah memakai Laravel, autentikasi, validasi input dasar, middleware admin, ownership check pada halaman booking pelanggan, CSRF untuk form web, dan integrasi provider pembayaran. Itu fondasi berguna, tetapi source saat ini belum dapat dinilai aman untuk transaksi penerbangan dengan data identitas penumpang.

Risiko terberat yang ditemukan:

1. Endpoint GET `/clear-cache` menjalankan perintah administrasi tanpa autentikasi/otorisasi.
2. Dokumen KTP dan paspor disimpan di disk `public`; e-tiket juga dibuatkan URL publik. Ini berisiko membuka data identitas kepada siapa pun yang memperoleh URL atau dapat menebaknya.
3. Admin dapat mengatur status pesanan dengan string bebas; upload e-tiket langsung mengubah pembayaran menjadi `Success` tanpa memeriksa transaksi.
4. Webhook tidak sepenuhnya idempoten/monotonik dan tidak mencatat deduplikasi event. Status `pending`/gagal yang datang terlambat berpotensi menurunkan status booking yang telah lunas.
5. Tidak ada hold atau pengurangan kursi saat booking dibuat. Dua pembeli dapat memesan kursi terakhir secara bersamaan.
6. Validasi booking tidak mengikat jumlah penumpang terhadap jumlah record, tidak memastikan penerbangan masih tersedia/akan berangkat, dan tidak memastikan tiket pulang benar-benar berpasangan. `multi_city` diperlakukan seperti satu penerbangan pulang.
7. Hapus bandara/maskapai dapat cascade ke flight, booking, penumpang, dan log. Edit flight juga dapat mengubah perjalanan yang sudah dipesan.
8. Dashboard transaksi memuat seluruh booking tanpa filter/pagination; modal hapus bukan proteksi karena endpoint menerima delete tanpa cek dependensi.
9. Test yang terlihat tidak menguji booking, pembayaran, webhook, otorisasi dokumen, aturan hapus/arsip, atau transisi status.

**Putusan:** jangan anggap struktur Laravel, tampilan modal konfirmasi, atau keberhasilan checkout sebagai bukti transaksi aman. Tutup temuan P0 sebelum produksi dan buktikan aturan tersebut lewat test. Rekomendasi UX di laporan ini adalah praktik kontrol operasional yang umum; audit source ini bukan sertifikasi terhadap satu standar internasional atau jaminan bebas insiden. “Aman dari semua masalah di masa depan” tidak bisa dijamin oleh satu refactor/audit; sasaran realistisnya ialah kontrol berlapis, regression test, monitoring, backup, dan patch rutin.

## 2. Cakupan dan Batasan

Audit ini membaca source Laravel, routes, beberapa migrations/models/controllers/services/views/config, test inventory, serta struktur dan bagian representatif proyek pembanding. Ini bukan penetration test, audit server, pemeriksaan database produksi, pemeriksaan kredensial provider, atau review menyeluruh semua template dan versi dependency.

- **Terkonfirmasi:** terlihat langsung pada implementasi yang dibaca.
- **Risiko desain:** pola kode membuka kemungkinan dampak; perlu test/runtime confirmation.
- **Belum dapat dipastikan:** membutuhkan konfigurasi hosting/provider atau data runtime.
- **P0:** blocker sebelum transaksi/data sensitif nyata; **P1:** segera; **P2:** maintainability, konsistensi UI, dan penguatan reliability/operasional.

## 3. Temuan Prioritas

### P0-1. Endpoint pembersih cache tidak memiliki autentikasi

**Terkonfirmasi.** [routes/web.php](laravel_core/routes/web.php#L142)

Route `GET /clear-cache` memanggil `view:clear`, `config:clear`, `route:clear`, dan `cache:clear` tanpa middleware. Siapa pun dapat memicu operasi administrasi berulang kali, berpotensi mengganggu performa/availability dan state cache. GET juga bukan mekanisme operasi administrasi yang tepat.

**Perbaikan:** hapus route. Jalankan maintenance melalui CLI/deployment pipeline. Jika kebutuhan khusus mengharuskan endpoint internal, batasi jaringan, wajibkan autentikasi kuat, audit pemanggil, dan jangan gunakan GET publik.

### P0-2. KTP, paspor, dan e-tiket berada di storage publik

**Terkonfirmasi.** Upload dokumen memakai disk `public` di [BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L107); disk tersebut berakar di `storage/app/public` dan memiliki symlink publik di [filesystems.php](laravel_core/config/filesystems.php#L39). Halaman admin membentuk tautan publik untuk KTP/paspor di [order-detail.blade.php](laravel_core/resources/views/admin/order-detail.blade.php#L293), dan halaman order menautkan e-tiket melalui storage di [order-detail.blade.php](laravel_core/resources/views/frontend/order-detail.blade.php#L312).

Jika symbolic link `public/storage` aktif di deployment (pola Laravel yang umum), file dapat diakses langsung tanpa melewati middleware/authorization. Dokumen identitas adalah data berisiko tinggi; URL yang sulit ditebak bukan kontrol akses.

**Perbaikan:** pindahkan dokumen identitas dan tiket ke disk private di luar web root. Sediakan endpoint download yang mengecek role/ownership pada setiap request, atau URL bertanda tangan berumur pendek. Gunakan nama file acak dari server, validasi MIME/ukuran, pindai file, batasi retensi, enkripsi backup, dan audit akses/download.

### P0-3. Status pembayaran dapat dimanipulasi oleh workflow admin

**Terkonfirmasi.** [DashboardController.php](laravel_core/app/Http/Controllers/Admin/DashboardController.php#L91) memvalidasi `order_status` hanya sebagai string. Nilai bebas dapat disimpan dan nilai tertentu otomatis mengubah `payment_status` menjadi `Success` serta mengisi `paid_at` ([DashboardController.php](laravel_core/app/Http/Controllers/Admin/DashboardController.php#L104)). Upload e-tiket juga menetapkan pembayaran `Success` tanpa verifikasi provider ([DashboardController.php](laravel_core/app/Http/Controllers/Admin/DashboardController.php#L143)).

Upload tiket adalah tindakan fulfillment, bukan bukti uang diterima. Jika ini mendukung pembayaran manual WhatsApp, workflow itu tetap harus dibedakan dan diaudit, bukan disamakan dengan status provider.

**Perbaikan:** pisahkan status pembayaran (`pending`, `paid`, `failed`, `refunded`) dari pemenuhan tiket (`awaiting_ticket`, `ticket_uploaded`, `completed`). Buat transisi eksplisit melalui service/domain action dengan guard dan audit trail. Pembayaran manual perlu aksi khusus yang meminta referensi/bukti, jumlah, pelaku, waktu, dan alasan; upload tiket tidak mengubah status pembayaran.

### P0-4. Webhook: replay, urutan status, dan konsistensi transaksi belum kuat

**Terkonfirmasi sebagian; replay berdampak bergantung provider.**

- DOKU memverifikasi signature atas raw body, tetapi tidak memvalidasi umur `Request-Timestamp` atau menyimpan `Request-Id` yang telah diproses ([DokuService.php](laravel_core/app/Services/DokuService.php#L137)). Signature header ditulis ke log ketika invalid ([DokuWebhookController.php](laravel_core/app/Http/Controllers/DokuWebhookController.php#L23)); signature tidak diperlukan untuk diagnostik dan memperbesar risiko material replay tersimpan.
- DOKU status diperbarui tanpa transaksi/row lock. Duplicate `SUCCESS` yang datang bersamaan dapat melewati pemeriksaan `already_paid` sebelum salah satu request commit, berpotensi mengirim email ganda ([DokuService.php](laravel_core/app/Services/DokuService.php#L219)).
- Midtrans SDK meminta status transaksi ke server provider, yang lebih baik daripada mempercayai body callback mentah. Namun status booking langsung ditulis; event `pending`, `deny`, `expire`, atau `cancel` yang diproses belakangan dapat menimpa booking `Paid` ([MidtransWebhookController.php](laravel_core/app/Http/Controllers/MidtransWebhookController.php#L40)).
- Belum ada event provider unik untuk deduplikasi; status payment tidak memiliki jejak konsisten pada audit trail.

**Perbaikan:** simpan event provider dengan ID/request ID unik dan payload minimum yang disaring; cek timestamp sesuai toleransi resmi; jangan log signature. Verifikasi invoice, amount, currency, merchant/account dan status provider yang diizinkan. Terapkan transisi dalam DB transaction dengan row lock/optimistic versioning; status paid tidak boleh turun oleh event non-refund. Deduplikasi email dengan event key dan gunakan queue/outbox. Pastikan canonical request target/timestamp sesuai spesifikasi provider yang aktif.

### P0-5. Kursi tidak direservasi ketika booking dibuat

**Terkonfirmasi.** Search hanya memfilter `available_seats >= seatsRequired` di [FlightController.php](laravel_core/app/Http/Controllers/FlightController.php#L119). `BookingController::store` menghitung harga dan membuat booking tanpa mengurangi/menahan kursi atau mengunci row flight ([BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L65)).

Dua request paralel dapat sama-sama melihat kursi tersedia dan membuat order. UI lalu menjanjikan ketersediaan yang tidak dijaga oleh sistem.

**Perbaikan:** buat inventory hold atomik. Dalam transaksi DB, lock row flight atau conditional decrement (`available_seats >= requested`) dan buat hold dengan expiry. Konfirmasi hold saat pembayaran sukses; lepaskan saat gagal/expired. Uji concurrency: dua pembelian bersamaan untuk kursi terakhir hanya boleh menghasilkan satu hold sukses.

### P0-6. Booking menerima data yang tidak konsisten dengan pilihan perjalanan

**Terkonfirmasi.** Rules berada di [BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L25).

- `total_passengers` hanya memiliki batas minimum dan tidak sama-sama divalidasi terhadap `count(passengers)`.
- Array penumpang hanya diwajibkan minimal satu; `type` tidak dibatasi enum.
- Penerbangan dicek `exists`, bukan `is_available`, waktu keberangkatan, kapasitas, class/rute yang diminta, atau kelayakan tanggal.
- Flight pulang juga hanya dicek keberadaannya. Tidak dipastikan rute terbalik/tanggal benar atau masih tersedia.
- `multi_city` diperlakukan seperti round-trip dengan satu `return_flight_id`; model tidak menggambarkan multi-leg.
- Checkout GET menerima `total_passengers` dari query tanpa batas setara ([BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L155)).

**Dampak:** mismatch jumlah orang, kapasitas, dan total; booking untuk penerbangan yang tidak lagi tersedia; atau alur “multi-city” yang tidak merepresentasikan produk. Harga dihitung server-side, itu benar, tetapi validasi domain belum lengkap.

**Perbaikan:** gunakan Form Request/DTO. Tegaskan jumlah penumpang sama dengan jumlah record, batas bisnis, jenis penumpang, dan validasi pasangan penerbangan/tanggal di server. Simpan snapshot harga per leg/add-on. Jika multi-city belum didukung, tolak secara eksplisit, jangan petakan diam-diam ke round-trip.

### P0-7. Penghapusan master data dapat menghapus histori booking secara cascade

**Terkonfirmasi; dampak berantai berisiko kehilangan data transaksi.** Booking penerbangan pergi memakai `onDelete('cascade')` di [create_bookings_table.php](laravel_core/database/migrations/2026_06_23_070353_create_bookings_table.php#L22). Flight juga memakai cascade dari airline dan airport di [create_flights_table.php](laravel_core/database/migrations/2026_06_23_070350_create_flights_table.php#L18). Route admin mengizinkan hapus flight, airline, dan airport tanpa pemeriksaan relasi ([FlightController.php](laravel_core/app/Http/Controllers/Admin/FlightController.php#L156), [AirlineController.php](laravel_core/app/Http/Controllers/Admin/AirlineController.php#L48), [AirportController.php](laravel_core/app/Http/Controllers/Admin/AirportController.php#L33)). Dengan demikian, menghapus bandara atau maskapai dapat menghapus flight terkait; penghapusan flight dapat menghapus booking, penumpang, dan order status log. Relasi return flight memakai `set null`, sehingga histori perjalanan pulang juga dapat terputus. Penghapusan user juga perlu ditinjau karena booking memakai cascade ke user.

Modal di UI hanya meminta konfirmasi dan bahkan menyebut dampak mungkin terjadi; itu bukan proteksi karena request DELETE tetap diterima server. Tombol hapus tetap dapat dipanggil langsung tanpa melalui modal.

**Perbaikan:** transaksi/booking membuat flight dan master data yang dirujuk tidak boleh dihapus fisik. Gunakan `restrict`/FK tanpa cascade untuk relasi historis, status `inactive`/`archived` untuk menghentikan penjualan, dan snapshot rute/maskapai pada booking agar histori tetap terbaca. Tetapkan arti lifecycle secara eksplisit:

- **Aktif:** boleh dipakai untuk transaksi baru dan tampil pada pencarian pelanggan sesuai jadwal/ketersediaan.
- **Nonaktif:** tetap tersimpan, tetapi tidak boleh dipakai untuk transaksi baru dan tidak tampil di pencarian pelanggan; admin tetap dapat melihatnya lewat filter status.
- **Arsip:** tidak lagi menjadi data operasional aktif, tetap tersimpan untuk referensi/histori, tidak tampil di pencarian pelanggan, dan dapat dicari admin melalui tab/filter Arsip. Jika pemulihan dibutuhkan, sediakan aksi Pulihkan dengan validasi ulang sebelum aktif kembali.
- **Soft delete:** record diberi penanda seperti `deleted_at` dan biasanya disembunyikan query normal. Ini bukan otomatis fitur arsip; agar admin dapat menemukannya dari web, aplikasi harus menyediakan query/filter khusus, dan relasi histori perlu tetap dapat dibaca.
- **Hapus permanen:** record fisik dihapus. Bukan aksi rutin di dashboard; hanya boleh untuk data yang tidak pernah dipakai dan tidak memiliki relasi, setelah pemeriksaan server-side. Data yang wajib dihapus karena kebijakan privasi/retensi ditangani melalui proses purge atau anonimisasi terkontrol, tanpa menghapus histori transaksi yang wajib dipertahankan.

Secara UX, jangan tampilkan Hapus permanen sebagai aksi utama. Gunakan Nonaktifkan/Arsipkan untuk data operasional; sediakan tab/filter Aktif dan Arsip di dashboard admin agar tidak perlu mengakses phpMyAdmin. Untuk bandara/maskapai yang masih direferensikan flight dan flight yang punya booking/hold, arsip/nonaktifkan, jangan hapus. Booking pending juga harus ditangani lewat alur cancel/expire dan pelepasan inventory, bukan dihapus. Hapus fisik hanya jika tidak ada flight/booking/payment attempt/event/log terkait, dengan pengecekan ulang di server dalam transaksi; jangan mengandalkan tombol atau modal UI. Tambahkan test integritas untuk seluruh rantai airline/airport → flight → booking → passenger/log serta keterlihatan arsip melalui UI admin.

### P0-8. Perubahan penerbangan dapat mengubah kontrak booking yang sudah dibuat

**Terkonfirmasi pada alur admin.** Update flight menerima data tervalidasi sebagian lalu menyimpan `$request->all()` tanpa memeriksa apakah flight sudah dipakai booking di [FlightController.php](laravel_core/app/Http/Controllers/Admin/FlightController.php#L119). Form edit memungkinkan pengubahan maskapai, bandara, nomor, kelas, waktu, harga, dan jumlah kursi. Ini dapat membuat detail yang dilihat pelanggan setelah checkout berbeda dari perjalanan yang dibeli, atau mengurangi kapasitas di bawah jumlah penumpang yang sudah dipesan. Mengubah harga seharusnya tidak mengubah snapshot harga booking lama.

**Perbaikan:** untuk flight dengan booking/hold, blokir perubahan rute, maskapai, kelas, waktu, dan kapasitas yang melanggar inventory. Perubahan jadwal operasional harus menjadi alur disruption terpisah: preview daftar booking terdampak, alasan wajib, otorisasi sesuai peran, audit before/after, notifikasi pelanggan, serta kebijakan rebooking/refund. Perubahan harga hanya berlaku untuk order baru; simpan snapshot harga/rute saat booking. Terapkan aturan yang sama di backend, bukan hanya menonaktifkan input di UI.

### P0-9. Pesan error validasi disisipkan ke JavaScript tanpa escaping

**Terkonfirmasi.** [checkout.blade.php](laravel_core/resources/views/frontend/checkout.blade.php#L62) menyisipkan pesan dengan `{!! implode('<br>', $errors->all()) !!}` ke template literal JavaScript. Pesan saat ini mungkin statis, tetapi konteks JS/HTML berbeda dan dapat berubah jika input dimasukkan ke pesan.

**Perbaikan:** enkode data menggunakan helper JSON Laravel (`Js::from`/`@json` sesuai versi) dan render teks lewat `textContent`, bukan HTML mentah.

## 4. Temuan Tinggi Lainnya

### P1-1. Exception teknis/provider dikembalikan kepada browser

Temuan ini bukan karena `back()->with()` atau response JSON itu sendiri salah; keduanya sesuai untuk alur web dan API. Masalahnya adalah isi pesan teknis diteruskan ke pengguna: kegagalan simpan booking memasukkan `$e->getMessage()` ke error flash ([BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L138)); endpoint payment token mengembalikan pesan exception mentah sebagai JSON ([BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L246), [BookingController.php](laravel_core/app/Http/Controllers/BookingController.php#L290)); DOKU menyertakan response body provider dalam exception ([DokuService.php](laravel_core/app/Services/DokuService.php#L118)); admin status update juga meneruskan exception ke browser ([DashboardController.php](laravel_core/app/Http/Controllers/Admin/DashboardController.php#L136)); Midtrans webhook mengirim exception mentah dalam JSON ([MidtransWebhookController.php](laravel_core/app/Http/Controllers/MidtransWebhookController.php#L84)). Ini dapat membocorkan detail internal/provider dan membuat pesan error tidak stabil.

**Perbaikan:** tampilkan pesan aman dan konsisten beserta correlation/reference ID; log exception lengkap di server dengan redaksi PII/secret dan tanpa signature/token/payload sensitif. Untuk API gunakan status HTTP dan struktur error stabil; jangan tangkap exception hanya untuk mengembalikan teks mentah. Tambahkan timeout dan klasifikasi error provider.

### P1-2. Data identitas minim lifecycle/access control

Nomor KTP/paspor, tanggal lahir, nationality, email dan telepon disimpan pada booking/penumpang. Belum terlihat enkripsi kolom sensitif, retensi/penghapusan terjadwal, consent/tujuan spesifik, atau pembatasan akses selain admin. Evaluasi apakah semua data/berkas wajib bagi setiap rute. Terapkan minimisasi data, retensi, audit akses, backup terenkripsi, dan prosedur insiden sesuai kewajiban privasi.

### P1-3. Model addon kosong, harga addon hard-coded

Migration `booking_addons`, `insurance_options`, dan `baggage_options` hanya membuat ID/timestamp; harga asuransi/bagasi berupa angka tetap dalam controller. Tidak ada sumber konfigurasi operasional atau snapshot addon per penumpang/leg. Simpan opsi dan harga pilihan sebagai snapshot, atau hapus tabel kosong jika fiturnya tidak digunakan.

### P1-4. Semantik round-trip/add-on tidak eksplisit

Harga insurance/baggage dikali dua berdasarkan `trip_type`, tanpa model leg addon eksplisit. Pastikan kebijakan bisnis dan UI sama, lalu simpan breakdown harga per komponen/leg agar review, gateway, email, dan laporan konsisten.

### P1-5. Kolom Midtrans dipakai untuk DOKU

`midtrans_snap_token` menampung token Midtrans maupun payment URL DOKU; `midtrans_order_id` juga dipakai bersama. Kode membedakan format token dengan `FILTER_VALIDATE_URL`. Ini menyulitkan rekonsiliasi dan menambah kondisi format-provider.

**Perbaikan:** buat `payments`/`payment_attempts` dengan provider, provider transaction/reference, amount/currency, state, expiry, event/request ID dan timestamps. Satu booking boleh memiliki beberapa attempt tetapi hanya satu pembayaran terkonfirmasi.

### P1-6. Admin flight update melewati data tervalidasi

Admin update memvalidasi sebagian input lalu memanggil `$flight->update($request->all())` di [FlightController.php](laravel_core/app/Http/Controllers/Admin/FlightController.php#L127). Ganti dengan `$validated`/Form Request. Tambahkan class whitelist, departure ≠ arrival, batas harga/kursi, serta aturan mengubah flight yang sudah memiliki booking. Bulk create sebaiknya transaksional dan mencegah duplikasi jadwal.

### P1-7. Search airport publik tidak memiliki throttle/validasi input lengkap

`/search-airports` publik dan query-nya aman dari injeksi SQL karena query builder, tetapi `q` tidak diwajibkan string sebelum `strlen` dan endpoint tidak terlihat memakai throttle. Terapkan validasi string/panjang, rate limit, indeks, dan response field minimum.

### P1-8. Email pembayaran sinkron di webhook

Email dikirim langsung saat status success. SMTP lambat/gagal dapat memperlambat callback provider dan menyebabkan retry/kerja berulang. Queue-kan email setelah commit melalui outbox dan deduplikasi dengan event/booking key.

### P1-9. Audit trail booking tidak konsisten

`order_status_logs` tersedia, tetapi perubahan oleh webhook tidak dicatat konsisten dan tidak semua perubahan melewati satu transition service. Catat pelaku/sumber, status asal/tujuan, provider event, waktu, dan alasan; jangan masukkan rahasia/dokumen penuh ke log.

### P1-10. Dashboard transaksi tidak memiliki filter/pagination dan memuat seluruh booking

Dashboard admin memuat seluruh booking dengan `get()` di [DashboardController.php](laravel_core/app/Http/Controllers/Admin/DashboardController.php#L18), lalu tabelnya tidak memiliki pencarian, filter status/gateway/tanggal/rute, atau pagination di [dashboard.blade.php](laravel_core/resources/views/admin/dashboard.blade.php#L145). Sinkronisasi DOKU juga dilakukan pada request dashboard untuk beberapa booking pending. Data besar dapat membuat halaman lambat/boros memori dan rekonsiliasi provider menambah latency. Katalog penerbangan sudah memiliki filter dan pagination; jangan menyamaratakan bahwa semua tabel tidak memilikinya. Namun filter flight belum memvalidasi bentuk/panjang input secara eksplisit, dan label jumlah hasil memakai jumlah item di halaman saat ini, bukan total hasil query.

**Perbaikan:** query server-side dengan validasi allowlist untuk status/provider/tanggal/sort; pencarian terbatas dan terindeks; pagination dengan filter tetap terbawa saat berpindah halaman; tombol reset; empty state yang membedakan “belum ada data” dari “tidak ada hasil”; total hasil yang akurat; dan rentang waktu/timezone yang jelas. Pindahkan sinkronisasi provider ke job terjadwal/queue atau aksi rekonsiliasi terkontrol, jangan menjadikannya efek samping membuka dashboard. Export hanya bila ada kebutuhan, dengan otorisasi, audit, dan minimisasi PII.

### P1-11. UI penghapusan memberi rasa aman palsu dan pengelolaan master data belum lengkap

Bandara, maskapai, dan flight ditampilkan dengan aksi hapus yang memakai modal konfirmasi, tetapi server tidak mengecek dependensi atau memberi hasil “tidak bisa dihapus karena masih digunakan”. Halaman daftar bandara/maskapai juga mengambil semua baris tanpa pencarian/pagination dan hanya mendukung tambah/hapus; koreksi kode/nama memerlukan workflow berisiko hapus-buat ulang. Nilai nama dinamis dikirim lewat inline JavaScript `onclick`, sehingga perlu dihindari sebagai konteks data executable.

**Perbaikan UX dan kontrol:** sediakan edit dengan validasi uniqueness; aksi utama Nonaktifkan/Arsipkan; tab/filter Aktif dan Arsip; aksi Pulihkan jika kebijakan mengizinkan; jumlah dependensi dan tautan ke record terkait; tombol hapus permanen tidak ditampilkan untuk record berelasi; penjelasan dampak spesifik; dan respons server yang jelas bila terjadi konflik. Arsip/nonaktif tetap bisa dilihat dan dicari admin di web, tetapi dikecualikan dari pencarian dan pilihan transaksi pelanggan. Jangan mengandalkan phpMyAdmin untuk penggunaan operasional normal. Untuk operasi yang memang boleh dihapus permanen karena tidak pernah dipakai dan tanpa relasi, sediakan aksi sekunder terbatas atau alur maintenance khusus; dialog harus menyebut record yang akan dihapus, menyediakan pembatalan yang mudah, dan meminta konfirmasi eksplisit. Gunakan data binding yang aman, bukan interpolasi string ke handler JavaScript. Pastikan modal bisa dipakai keyboard, fokus dikembalikan setelah ditutup, label/status dapat dibaca screen reader, layout tabel berfungsi di layar kecil, dan pesan sukses/gagal tidak hanya dibedakan oleh warna. Untuk operasi berdampak tinggi, catat pelaku, waktu, alasan, nilai sebelum/sesudah, serta lakukan re-authentication/approval tambahan sesuai tingkat risiko.

### P1-12. Bulk penerbitan jadwal dapat tersimpan sebagian dan jadwal duplikat tidak dicegah

Bulk create membuat flight satu per satu tanpa transaction dan tanpa aturan unik kombinasi rute/nomor/waktu/kelas di [FlightController.php](laravel_core/app/Http/Controllers/Admin/FlightController.php#L84). Kegagalan di tengah loop dapat meninggalkan sebagian jadwal; submit ulang setelah timeout dapat membuat duplikat. Form juga tidak memastikan bandara asal dan tujuan berbeda.

**Perbaikan:** validasi keseluruhan batch terlebih dahulu, tolak asal=tujuan, definisikan business key jadwal dan kebijakan duplikasi, tulis batch secara atomik, tampilkan preview jumlah/rentang tanggal yang akan dibuat, dan berikan idempotency key untuk submit ulang yang aman.

## 5. Temuan Maintainability dan Konsistensi UI (P2)

Temuan berikut perlu diperbaiki untuk membuat codebase lebih mudah dirawat dan perilaku UI lebih konsisten, tetapi bukan pengganti atau prioritas di atas kontrol P0/P1. Priangan dapat menjadi referensi pola, bukan target menyalin struktur secara buta; proyek pembanding juga masih memiliki validasi inline dan beberapa tanggung jawab status di controller.

### P2-1. Booking controller memegang terlalu banyak tanggung jawab; Form Request belum dipakai untuk alur inti

**Terkonfirmasi.** Hanya `LoginRequest` dan `ProfileUpdateRequest` yang ditemukan pada `app/Http/Requests`; validasi booking dan admin flight tetap berada di controller. `BookingController::store` sekaligus memvalidasi payload, mengambil flight, menghitung tarif/add-on, membuka transaksi, menyimpan booking/penumpang, dan mengunggah dokumen. Integrasi DOKU sudah memiliki `DokuService`, jadi bukan berarti aplikasi sama sekali tidak punya service; batas service saat ini terutama belum mencakup orkestrasi booking dan konsistensi transisi.

**Rekomendasi:** ekstrak Form Request untuk validasi bentuk/otorisasi (`StoreBookingRequest`, search, admin flight, status, upload). Pindahkan orkestrasi booking, harga snapshot, transaksi DB, dan file compensation ke `BookingService`/use-case yang terfokus; pertahankan adapter provider untuk komunikasi DOKU/Midtrans dan transition service untuk status. Controller menjadi tipis: menerima request tervalidasi, memanggil use case, lalu memilih response. Jangan memindahkan seluruh logika ke satu service besar. Coverage test harus mengikuti batas use case dan aturan domain.

### P2-2. Shell/layout dan komponen Blade belum menjadi pola bersama untuk halaman utama

**Terkonfirmasi.** Komponen Blade tersedia dan dipakai terutama oleh scaffold auth/profile, tetapi halaman utama checkout dan halaman admin mendefinisikan shell HTML/head sendiri serta mengulang konfigurasi font/icon/CSS; admin memakai header bersama namun tidak satu layout bersama. Berbeda dengan Priangan yang lebih banyak membungkus halaman dalam layout komponen. Ini meningkatkan risiko markup, alert, navigation, responsive behavior, dan aksesibilitas berubah tidak seragam.

**Rekomendasi:** buat layout terpisah sesuai batas produk (misalnya layout publik dan admin) dengan slot title/content/scripts; standarkan komponen alert, validation summary, field/error, pagination, status badge, table responsive, dan confirmation dialog. Terapkan bertahap pada halaman yang sering digunakan, pertahankan tampilan/fungsi existing, dan uji breakpoint mobile/desktop serta aksesibilitas keyboard. Jangan membuat komponen abstrak untuk markup yang belum berulang.

### P2-3. Pola redirect/flash pada web valid, tetapi error feedback tidak seragam dan checkout menduplikasi error

`back()->with('success', ...)` adalah pola Post/Redirect/Get yang wajar untuk form web; redirect bernama juga valid ketika alur harus berpindah halaman. JSON cocok untuk endpoint AJAX/webhook. Jadi keberadaan variasi tersebut bukan otomatis cacat. Namun format pesan dan tujuan redirect belum dibakukan antar controller, dan checkout menampilkan error validation sekaligus di notification JavaScript dan daftar inline ([checkout.blade.php](laravel_core/resources/views/frontend/checkout.blade.php#L60), [checkout.blade.php](laravel_core/resources/views/frontend/checkout.blade.php#L73)).

**Rekomendasi:** definisikan konvensi per jenis interaksi: web form memakai redirect + flash success/error atau error bag field yang konsisten; validation failure mempertahankan input aman saja (jangan repopulate file/PII sensitif tanpa pertimbangan); request AJAX memakai JSON dengan status code dan schema stabil; webhook memakai respons protokol provider tanpa membocorkan detail internal. Tampilkan validation summary satu kali dan error dekat field yang relevan; pastikan notifikasi sukses/gagal punya teks, ikon/semantik, dan perilaku yang konsisten. Hindari mengubah setiap respons menjadi helper generik bila Laravel default sudah jelas.

### P2-4. Standar review dan kualitas komponen belum dibuktikan dengan test UI yang memadai

Audit ini tidak menemukan test khusus yang mengunci konsistensi layout/komponen, empty/loading/error state, atau aksesibilitas alur admin. Rekomendasi penggunaan component/layout saja tidak menjamin hasil UI konsisten.

**Rekomendasi:** tambahkan feature/browser test untuk alur penting (form validasi, error provider generik, status flash sekali, tabel/filter/pagination, modal destructive keyboard, dan tampilan mobile), serta checklist review komponen. Gunakan lint/format/static analysis sesuai toolchain yang sudah dipakai; jangan menambah framework baru tanpa kebutuhan.

## 6. Risiko Desain dan Edge Case Logika

1. **Kode booking:** `Str::random(4)` memiliki ruang kode pendek; unique index mencegah duplikasi tersimpan tetapi collision dapat membuat order gagal. Gunakan UUID/ULID atau identifier acak panjang dan retry collision.
2. **File orphan:** upload dilakukan di dalam alur transaksi DB, tetapi rollback DB tidak membatalkan file yang sudah disimpan. Kegagalan di tengah loop dapat meninggalkan dokumen orphan. Hapus file pada kegagalan atau pisahkan staging/commit dengan kompensasi.
3. **Data penumpang:** `type` tidak divalidasi; DOB tidak dihubungkan ke kategori usia. Tambahkan aturan domain sesuai kebijakan tiket.
4. **Harga historis:** harga tiket per leg tidak disimpan sebagai snapshot. Perubahan data flight dapat membuat tampilan/rekonsiliasi berbeda dari harga transaksi.
5. **Status string bebas:** `payment_status`/`order_status` berupa string tanpa constraint; typo/varian dapat merusak laporan. Gunakan enum/value object dan transition service.
6. **Cancel/refund:** `Cancelled` disamakan dengan `Failed/Expired`; belum terlihat state refund/partial refund. Definisikan alur refund terpisah.
7. **Hapus akun:** booking memiliki user FK cascade. Penghapusan akun dapat menghapus histori yang mungkin dibutuhkan untuk akuntansi/operasi. Tentukan soft delete/anonymization dan retensi.
8. **Callback browser:** redirect dari provider tidak boleh menjadi bukti bayar. Perubahan fulfillment harus menunggu status server-side yang terverifikasi.
9. **Harga integer:** tetapkan batas maksimum input/perkalian untuk mencegah nilai ekstrem/overflow dan pastikan currency konsisten.
10. **`env()` di view/controller:** beberapa akses langsung terlihat untuk Midtrans. Gunakan `config()` agar konsisten saat `config:cache`; hanya client key publik boleh dirender di HTML.
11. **Master airport default:** homepage mengasumsikan airport CGK/DPS tersedia; `welcome.blade.php` dereference `$defaultDeparture` dan `$defaultArrival` tanpa fallback ([welcome.blade.php](laravel_core/resources/views/frontend/welcome.blade.php#L314)). Test homepage gagal saat database test tidak memiliki airport tersebut. Pastikan seed wajib dijalankan dan tampilkan state konfigurasi yang terkendali bila data belum tersedia.

## 7. Perbandingan dengan Priangan Kilat Express

### Pola lebih matang yang layak diadopsi

- **Validasi terpisah:** `StorePaketRequest` memusatkan rules di [StorePaketRequest.php](../../priangan-kilat-express-web-only/app/Http/Requests/StorePaketRequest.php).
- **Service domain:** `PaketService` mengorkestrasi zona/tarif, normalisasi, pembuatan resi, paket dan riwayat dalam transaction di [PaketService.php](../../priangan-kilat-express-web-only/app/Services/PaketService.php).
- **Role boundary jelas:** route admin, manager, kurir dikelompokkan melalui middleware di [routes/web.php](../../priangan-kilat-express-web-only/routes/web.php#L32); middleware peran punya satu tanggung jawab di [PeranMiddleware.php](../../priangan-kilat-express-web-only/app/Http/Middleware/PeranMiddleware.php).
- **Web/API dipisah:** endpoint kurir berada di `routes/api.php`, memakai `auth:sanctum`; detail/perubahan paket mengikat query ke `kurir_id` user di [KurirApiController.php](../../priangan-kilat-express-web-only/app/Http/Controllers/Api/KurirApiController.php#L181). Middleware login saja tidak cukup; objek tetap perlu di-scope ke pemilik.
- **Controller, service, Request, middleware, dan komponen Blade** dapat membuat tanggung jawab lebih mudah dicari dibanding route Easily Travel yang mencampur endpoint/closure; ini arah perbaikan, bukan klaim bahwa Priangan sudah konsisten sempurna.
- **Dokumentasi/self-check bisnis** membantu menjelaskan kebutuhan, jika setiap klaim acceptance diterjemahkan menjadi automated tests.

### Yang tidak boleh dianggap bukti keamanan

- Login/reset API yang dibaca belum terlihat memakai throttle. OTP enam digit dapat dicoba berulang; endpoint lupa password membedakan email tidak terdaftar; reset OTP perlu batas percobaan, anti-enumerasi, konsumsi one-time atomik, dan pencabutan token Sanctum setelah reset.
- Test inventory yang terlihat hanya `ExampleTest`; README/self-check bukan pengganti regression/security tests.
- Route closure dashboard berisi query langsung. Pemisahan service tidak diterapkan mutlak.
- Service layer tidak otomatis menghilangkan race condition atau menjamin aturan bisnis benar.
- `StorePaketRequest::authorize()` mengembalikan `true`; akses tetap bergantung pada route middleware/policy. Setiap endpoint harus diperiksa.

### Rekomendasi penerapan pola

Adopsi batas tanggung jawabnya, bukan memindahkan semua kode sekaligus:

1. Form Request untuk `StoreBookingRequest`, `SearchFlightRequest`, request status/upload, serta admin flight.
2. `BookingService` untuk kalkulasi/snapshot; interface gateway dengan adapter DOKU dan Midtrans; webhook processor untuk verifikasi event dan state transition.
3. Policies untuk Booking, PassengerDocument, dan flight admin; scope query pelanggan tetap wajib pada setiap endpoint.
4. Satu transition service yang menjaga transaction/locking dan audit trail.
5. Response allowlist/resource, bukan serialisasi model penumpang penuh tanpa seleksi field.
6. Tetap modular monolith Laravel. Belum ada kebutuhan yang terbukti untuk microservices; service/modul internal memberi manfaat tanpa kompleksitas network tambahan.

Baseline “minimal setara” yang disarankan ialah: request kompleks dipisahkan dari controller; use case transaksi memiliki batas service yang jelas; controller hanya mengorkestrasi HTTP; browser/webhook/API punya kontrak response yang tepat dan tidak membocorkan exception; halaman publik/admin menggunakan layout dan komponen bersama untuk pola berulang; serta aturan penting dibuktikan oleh automated tests. Ini tidak mensyaratkan semua query sederhana harus dipindah ke service atau semua markup harus menjadi komponen.

## 8. Target Arsitektur

```text
HTTP Route
  -> Auth + Role/Policy + Rate Limit
  -> Form Request (validasi bentuk dan otorisasi)
  -> Application Action / Service
       -> aturan domain (flight, passenger count, schedule, price)
       -> DB transaction + inventory hold + immutable price snapshot
       -> payment attempt
  -> Gateway adapter (DOKU atau Midtrans)

Provider webhook
  -> signature + timestamp + deduplikasi request/event
  -> persist provider event
  -> lock payment/booking + validasi amount/currency/reference
  -> state transition + audit event + outbox
  -> queue: email / release seat / fulfillment notification
```

Jangan menjadikan service sebagai tempat menaruh semua kode. Setiap kelas perlu satu alasan berubah: validasi request, orkestrasi use case, adapter provider, transisi domain, akses data, atau presentasi.

## 9. Blueprint Perubahan: Kondisi Sekarang → Target

> Blueprint ini menerjemahkan temuan audit menjadi gambaran perubahan yang bisa dijadikan acuan implementasi. “Area kode” adalah titik awal yang telah terlihat saat audit, bukan janji bahwa hanya file tersebut yang akan berubah. Perubahan schema harus dibuat sebagai migration baru untuk database yang sudah berjalan; jangan mengedit migration lama yang mungkin sudah diterapkan di production. Urutan pengerjaan mengikuti dependency dan harus disertai backup, staging verification, dan rollback plan.

### 9.1 Lifecycle data dan penghapusan

**Before:** endpoint admin dapat menghapus flight, airline, dan airport tanpa pemeriksaan relasi; foreign key cascade dapat menghapus data berantai. Tombol/modal “Hapus” hanya konfirmasi visual. Tidak ada status arsip yang dikelola melalui UI.

**After:** data operasional memiliki status eksplisit `active`/`inactive` atau `archived` sesuai kebutuhan domain. Data nonaktif/arsip tidak dapat dipakai dalam transaksi baru dan tidak tampil dalam pencarian pelanggan; admin dapat menemukannya lewat tab/filter web, melihat dependensi, dan memulihkan data jika kebijakan mengizinkan. Flight/master data yang sudah direferensikan booking/payment/event/log tidak dihapus permanen. Hapus permanen hanya untuk record tanpa dependensi dan dengan server-side guard; semua tindakan arsip, pulih, atau purge yang berdampak dicatat.

**Area perubahan:** models dan query `Flight`, `Airline`, `Airport`; admin controllers dan routes untuk delete/status; halaman daftar admin; seluruh query pencarian publik; FK/migration baru untuk mengganti perilaku cascade dengan restrict yang sesuai; snapshot informasi flight pada transaksi.

**Acceptance:** delete langsung ke endpoint pun ditolak jika masih ada relasi; arsip tetap terlihat/dapat dicari oleh admin; data arsip tidak dapat dipesan pelanggan; restore mengaktifkan kembali hanya setelah validasi; booking lama tetap menampilkan nama/rute/jadwal saat transaksi dibuat; tidak ada penghapusan passenger/payment/log sebagai efek samping.

### 9.2 Flight, booking, kursi, dan perubahan jadwal

**Before:** jumlah kursi hanya diperiksa pada pencarian; booking tidak membuat hold atomik. Admin dapat mengedit/hapus flight yang telah dipesan melalui CRUD reguler. Data harga/rute historis belum seluruhnya disimpan sebagai snapshot.

**After:** buat inventory hold berumur terbatas secara atomik sebelum order menunggu pembayaran. Pembayaran sukses mengonfirmasi hold; gagal/expired/cancel melepaskannya secara idempoten. Validasi server memastikan jumlah passenger sama dengan data passenger, flight tersedia dan belum berangkat, pasangan outbound/return masuk akal, rute/tanggal valid, serta kapasitas mencukupi. Harga per leg, addon, mata uang, rute, maskapai, dan waktu yang disetujui disimpan sebagai snapshot immutable pada transaksi. CRUD biasa tidak boleh mengubah atribut perjalanan yang dipakai order; perubahan operasional masuk workflow disruption terpisah.

**Area perubahan:** `BookingController`, `FlightController`, model/migration flight dan booking, relasi passenger/addon, pencarian dan checkout/review; Form Request dan service/action baru; migration inventory hold dan price/route snapshot.

**Acceptance:** dua request bersamaan untuk kursi terakhir hanya menghasilkan satu hold; hold kedaluwarsa dilepas sekali; status paid tidak menggandakan kapasitas/notifikasi; perubahan harga flight tidak mengubah order lama; perubahan jadwal ber-booking menampilkan dampak dan mewajibkan alasan/otorisasi serta catatan/notifikasi; multi-city ditolak sampai benar-benar didukung sebagai multi-leg.

### 9.3 Payment, webhook, dan transisi status

**Before:** status pembayaran dan pemenuhan tiket bercampur; upload e-ticket dapat mengubah payment menjadi success; DOKU dan Midtrans berbagi kolom bernama Midtrans; webhook belum konsisten deduplikasi, locking, audit, dan monotonic transition.

**After:** pisahkan status payment, booking/fulfillment, dan refund. Hanya bukti pembayaran server-side yang diverifikasi provider atau aksi manual berotorisasi dengan nominal/referensi/alasan yang dapat menandai pembayaran lunas; upload tiket hanya memengaruhi fulfillment. Buat payment attempt per provider dan simpan provider reference, amount/currency, expiry, status, serta event ID. Webhook diverifikasi dan dideduplikasi, diproses dalam transaksi dengan row lock/guard, tidak dapat menurunkan paid menjadi pending/failed, dan menulis audit event/outbox. Email/notifikasi diproses setelah commit melalui queue.

**Area perubahan:** `DokuService`, `DokuWebhookController`, `MidtransWebhookController`, `BookingController::getSnapToken`, admin dashboard status/upload; tabel/migration payment attempts/provider events/outbox; state transition service dan queue jobs.

**Acceptance:** signature/referensi/nominal/currency salah tidak mengubah state; replay tidak menggandakan email atau efek lain; event terlambat tidak menurunkan state paid; upload tiket tidak mengubah payment state; setiap perubahan punya source/actor/time/reason; browser redirect saja tidak dianggap bukti pembayaran.

### 9.4 Privasi, dokumen, dan otorisasi

**Before:** file KTP/paspor/e-ticket menggunakan public storage URL. Akses dokumen dan retention lifecycle belum terkontrol penuh.

**After:** simpan dokumen identitas/tiket pada private disk di luar web root. Unduh melalui endpoint yang memeriksa policy/ownership pada setiap request atau signed URL singkat. Gunakan nama acak, validasi file/content dan ukuran, batas akses, audit download, masa retensi, serta prosedur purge/anonimisasi. Respons halaman/API menggunakan allowlist field minimum, bukan seluruh model passenger.

**Area perubahan:** `BookingController` upload, admin/customer order detail views, filesystem configuration, policies, private download controller/route, storage migration/job, logging dan retention policy.

**Acceptance:** URL publik lama tidak lagi menjadi jalur akses; user A gagal mengakses dokumen user B; admin tanpa izin ditolak; URL sementara kadaluarsa; file tidak masuk log/response; purge tidak menghapus data finansial yang harus dipertahankan.

### 9.5 Boundary Laravel: Request, controller, service, policy

**Before:** request inti booking memuat validasi, lookup, kalkulasi harga, database transaction, upload, dan persistence dalam satu controller method. Validasi utama tersebar inline; policy/authorization per resource belum menjadi pola konsisten. DOKU sudah memiliki service, tetapi keseluruhan use case booking belum dipisahkan.

**After:** route mengarah ke controller tipis; Form Request memvalidasi bentuk input dan otorisasi request; service/action mengorkestrasi satu use case bisnis; policy memutuskan akses resource; gateway adapter menangani protokol provider; transition service menjaga state dan audit. Service tidak menjadi “god object”, dan query sederhana tidak perlu dipindahkan tanpa alasan.

**Area perubahan:** `app/Http/Requests` (booking, search/admin flight/status/upload), `app/Http/Controllers`, `app/Services` atau namespace Actions/Domain yang disepakati, `app/Policies`, routes, tests.

**Acceptance:** controller tidak menghitung total atau mengelola rangkaian persistence/file; aturan validasi kompleks dapat diuji sendiri; ownership/role diuji per endpoint; setiap service punya satu use case jelas; perilaku lama yang sah tetap terlindungi regression test.

### 9.6 Kontrak response dan error handling

**Before:** web redirects dengan flash sudah digunakan dan secara pola itu valid, tetapi beberapa catch mengembalikan `$e->getMessage()` ke web/API/webhook. Checkout menampilkan validation errors lewat notification dan daftar sekaligus.

**After:** tetapkan konvensi per transport. Form web: redirect/PRG, flash success/error aman, error bag per field dan old input yang tidak mengembalikan file/PII sensitif. AJAX/API: status HTTP yang sesuai dan JSON schema error stabil. Webhook: respons minimal sesuai kontrak provider. Exception teknis: detail dicatat di log tersaring dengan correlation ID, sedangkan pengguna menerima pesan generik yang dapat ditindaklanjuti; jangan log signature/token/PII penuh. Validation summary tampil satu kali dan error spesifik dekat field terkait.

**Area perubahan:** semua `catch` di booking/admin/webhook/payment, exception handling/config logging, Blade alert/validation components, frontend payment AJAX.

**Acceptance:** tidak ada provider body/stack trace/secret di response; log punya correlation ID tanpa sensitive payload; status HTTP dan body konsisten untuk success/validation/conflict/provider failure; pesan validasi checkout tidak ganda; browser tidak menganggap error teknis sebagai error input pengguna.

### 9.7 Layout, reusable Blade components, dan UX

**Before:** komponen Blade sudah ada untuk scaffold auth/profile dan beberapa elemen, tetapi halaman checkout/admin utama masih mendefinisikan shell HTML/head sendiri dan mengulang header/font/icon/style. Alert, form error, status badge, table, dan dialog belum memiliki satu konvensi lintas halaman.

**After:** buat layout terpisah untuk public dan admin, misalnya `<x-layouts.public>` dan `<x-layouts.admin>` (atau Blade `@extends` jika itu pola yang dipilih), dengan slot title/content/scripts. Pecah pola yang berulang menjadi komponen: alert/validation summary, field + error, status badge, pagination, responsive table, confirmation dialog, breadcrumbs, dan navigation. Pertahankan komponen domain yang sudah ada; jangan membungkus seluruh halaman ke satu komponen generik.

**Area perubahan:** `resources/views/layouts`/`resources/views/components`, layout scaffold auth, frontend checkout/review/order views, admin dashboard/airline/airport/flight/order views, assets/build pipeline.

**Acceptance:** satu perubahan header/global alert tidak perlu diedit di setiap halaman; status/validation feedback konsisten; modal keyboard accessible dan mengembalikan fokus; tabel tetap dapat digunakan di mobile; tidak ada duplikasi error/markup shell baru; visual regression pada halaman utama tidak mengubah alur bisnis.

### 9.8 Dashboard operasional dan filter

**Before:** dashboard transaksi memuat seluruh booking dan melakukan sebagian sync DOKU saat halaman dibuka; belum ada filter/pagination. Katalog flight punya filter/pagination tetapi perlu validasi query dan total count yang benar. Daftar master data belum memiliki workflow arsip/pulih/pencarian yang lengkap.

**After:** gunakan query server-side, pagination, search terbatas, filter status payment/fulfillment/provider/rute/rentang tanggal, allowlist sort, reset filter, total hasil akurat, filter tersimpan ketika pindah halaman, dan empty state yang membedakan database kosong dari hasil filter kosong. Sinkronisasi provider dijalankan melalui queue/scheduler atau aksi eksplisit dengan izin, bukan efek samping GET dashboard. Master data menyediakan tab Aktif/Arsip dan pencarian; archived items tidak masuk pilihan transaksi pelanggan.

**Area perubahan:** `Admin/DashboardController`, `Admin/FlightController`, dashboard dan daftar view, query scopes/indexes, scheduler/jobs, frontend search query.

**Acceptance:** query dashboard tidak mengambil semua record; filter dan pagination dapat dikombinasikan/reset; sort hanya field yang diizinkan; state filter dan jumlah total benar; membuka dashboard tidak memanggil provider; data arsip bisa ditemukan admin tetapi tidak bisa dibooking.

### 9.9 Migrasi data, audit trail, dan rollout

**Before:** status lama berupa string campuran; file tersimpan di public disk; kolom payment provider dipakai bersama; penerapan perubahan ke data produksi dan rollback belum dibuktikan dalam audit source.

**After:** inventarisasi dan backup terlebih dahulu; buat schema baru secara additive; backfill status/provider/snapshot dengan mapping tervalidasi; pindahkan file private dengan checksum dan audit; verifikasi jumlah record dan relasi; deploy kompatibel bertahap; baru setelah verifikasi, hentikan penggunaan kolom lama. Siapkan rollback yang tidak menghapus data baru dan jangan menaruh secret/PII ke migration log.

**Area perubahan:** migration baru, command/job backfill, storage copy tooling, monitoring/alerting, deployment checklist dan operator runbook.

**Acceptance:** dry-run memberi jumlah record sumber/tujuan; migration dapat diulang dengan aman; checksum/file counts dan FK integrity cocok; backup restore pernah dicoba; cutover serta rollback diuji di staging sebelum production.

### 9.10 Urutan implementasi dan Definition of Done

1. Tutup risiko akses publik dan kebocoran exception: hapus `/clear-cache`, private storage/authorization, safe error responses, verifikasi konfigurasi production.
2. Kunci integritas transaksi: payment/fulfillment state, webhook idempotency, atomic seat hold, snapshot, aturan edit/archive/delete, dan cancellation/refund.
3. Tambahkan test regression untuk security, business rules, FK/data retention, dan concurrency sebelum refactor besar.
4. Refactor per use case: Form Request → controller boundary → service/action/policy; pertahankan kontrak route yang dipakai UI.
5. Terapkan layout/components dan perbaiki dashboard/filter/accessibility secara bertahap.
6. Jalankan migrasi/backfill di staging, verifikasi backup/restore, lakukan rollout terpantau, kemudian hapus jalur/kolom lama hanya setelah tidak dipakai.

Satu tahap dinyatakan selesai bila acceptance test terkait lulus, tidak ada data histori yang hilang, log/response tidak membocorkan data sensitif, migration/rollback terdokumentasi, dan alur pelanggan/admin utama telah diperiksa di desktop serta mobile. Refactor style saja tidak dapat menandai kontrol keamanan sebagai selesai.

## 10. Urutan Perbaikan

### Tahap 0: sebelum produksi/data nyata

1. Hapus `/clear-cache`.
2. Pindahkan KTP/paspor/e-tiket ke private storage dan buat download authorization.
3. Pisahkan payment dari fulfillment; upload tiket tidak boleh menetapkan paid; batasi transisi admin.
4. Tutup replay/double processing webhook, cek amount/currency/reference, cegah paid downgrade, queue-kan email.
5. Implementasikan hold kursi atomik; jika belum tersedia, jangan tampilkan/menjanjikan kapasitas yang tidak dijaga.
6. Validasi jumlah penumpang, flight pair, status/waktu/kapasitas, dan dukungan `multi_city` secara eksplisit.
7. Ganti cascade delete histori dengan archive/restrict flow.
8. Blokir pengubahan flight yang sudah dipesan melalui CRUD biasa; siapkan workflow disruption, notifikasi pelanggan, dan rebooking/refund sebelum mengubah jadwal transaksi terdampak.
9. Hilangkan output validasi unescaped ke JavaScript.
10. Pastikan `APP_ENV=production`, `APP_DEBUG=false`, HTTPS, key rahasia, tidak ada secret di Git, dan web root hanya menunjuk `public_html`.

### Tahap 1: stabilisasi reliability/data

1. Buat model payment attempt dan snapshot harga/addon.
2. Tambahkan Form Request, Policies, transition service, provider event audit dan outbox.
3. Terapkan konvensi response/error aman, exception logging tersaring, serta satu validation summary yang konsisten.
4. Tambahkan layout publik/admin dan komponen Blade untuk pola UI berulang; lakukan migrasi bertahap.
5. Tambahkan pagination, query/index review, batas request/upload, rate limit, timeout provider.
6. Definisikan retensi/anonimisasi data identitas, backup terenkripsi, restore drill, logging/alerting, dan rotasi credential.
7. Buat rekonsiliasi berkala untuk pembayaran pending; idempoten dan mengirim alert bila status/amount berbeda.

### Tahap 2: test suite minimum

- Booking: passenger count mismatch, round-trip invalid, flight expired/unavailable, price snapshot, addon calculation.
- Inventory: dua pembelian bersamaan untuk kursi terakhir; satu hold berhasil.
- Authorization: pelanggan A tidak bisa membaca booking/dokumen B; buyer tidak bisa memanggil operasi admin.
- Files: dokumen tidak bisa diakses tanpa auth; URL sementara kadaluarsa.
- Webhook: signature invalid/valid, timestamp stale, duplicate request ID, duplicate success, success lalu failed, amount mismatch, invoice unknown, email sekali.
- Admin: upload tiket tidak mengubah payment menjadi paid; status illegal ditolak; archive flight tidak menghapus booking.
- Referential integrity: hapus airline/airport yang masih dipakai ditolak/diarsipkan; flight dengan booking/hold tidak dapat dihapus; passenger, payment attempt, dan status log tetap utuh setelah master data diarsipkan; penghapusan tanpa relasi mengikuti aturan eksplisit.
- Flight operations: edit jadwal/rute flight ber-booking ditolak dari CRUD biasa; workflow disruption mencatat perubahan dan daftar pelanggan terdampak; harga booking lama tetap memakai snapshot.
- Admin UX: filter dashboard mempertahankan state saat pagination/reset; status, rentang tanggal/timezone, total hasil, empty state, dan error conflict jelas; kontrol destructive dapat diakses keyboard dan mengumumkan feedback.
- Bulk schedule: validasi asal/tujuan, duplikasi, batch atomicity, dan submit ulang tidak membuat jadwal parsial/ganda.
- Payment integration: mock provider untuk feature test, lalu sandbox end-to-end terkontrol.
- Operasional: backup restore drill dan deployment dengan `config:cache`.

## 11. Checklist Deployment yang Belum Bisa Dibuktikan

Source menunjukkan `public_html/index.php` mem-bootstrap aplikasi dari sibling `laravel_core`. Ini valid **hanya jika** document root web server benar-benar `public_html` dan web server tidak menyajikan `laravel_core` secara langsung. Konfigurasi Hostinger/web server tidak tersedia untuk audit.

- Pastikan `.env`, `artisan`, `vendor`, `storage/logs`, dan source tidak dapat diakses/diunduh sebagai static files.
- Wajib HTTPS; cookie `Secure`, `HttpOnly`, `SameSite` sesuai flow; session ID diregenerasi setelah login; proxy HTTPS dikonfigurasi benar.
- `APP_DEBUG=false`, `APP_ENV=production`, log tidak memuat payload/PII, dan error response tidak memuat exception.
- DOKU/Midtrans production key dipasang sebagai secret hosting, tidak di-commit; production tidak menggunakan sandbox.
- Patch PHP/web server, Composer dependencies, Node build artifact dan OS; audit dependency di pipeline.
- DB user minimum privilege; database tidak terbuka publik; backup terenkripsi dan restore pernah diuji.
- Folder writable hanya seperlunya; dokumen private berada di luar document root.
- Monitoring HTTP/queue/DB, alert webhook/payment reconciliation, dan incident response/credential rotation tersedia.
- Nonaktifkan demo/default user; jangan menjalankan seeder development di production.

## 12. Kondisi Test dan Kesimpulan

Test inventory Easily Travel berisi test contoh, profile, dan auth scaffold; tidak terlihat test booking/pembayaran/webhook. Test dijalankan dari `laravel_core`: **24 passed, 1 failed, 61 assertions**. `Tests\Feature\ExampleTest` gagal karena homepage mengembalikan 500 ketika data airport default tidak tersedia; view mengakses properti `id` pada null di [welcome.blade.php](laravel_core/resources/views/frontend/welcome.blade.php#L314). Ini membuktikan homepage bergantung pada data master CGK/DPS, bukan membuktikan production pasti gagal bila seed production benar. Tambahkan seed/factory untuk kondisi sukses dan test untuk kondisi master data kosong.

Priangan adalah acuan yang lebih baik untuk organisasi Request, Service, Middleware, route group, API, dan UI component. Namun kedua proyek belum memiliki bukti test otomatis yang memadai dari inventory yang dibaca; Priangan juga perlu penguatan rate limit/OTP. Gunakan pola arsitekturalnya sebagai arah, bukan sertifikat keamanan.

**Putusan akhir:** Easily Travel belum layak menerima transaksi dan dokumen identitas produksi sebelum temuan P0 ditutup serta diverifikasi dengan test. Urutan yang paling aman: lindungi file privat, pastikan paid hanya bersumber dari verifikasi, lindungi webhook dan inventory, lalu buktikan semuanya melalui test. Setelah kontrol inti stabil, pemindahan controller logic ke Request/Service/Policy akan meningkatkan keterawatan tanpa mengubah perilaku bisnis secara liar.