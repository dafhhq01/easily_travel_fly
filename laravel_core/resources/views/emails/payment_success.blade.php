<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
</head>
<body style="font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif; background-color: #f4f7f6; margin: 0; padding: 20px;">
    
    <div style="max-width: 600px; margin: 0 auto; background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        
        <!-- Header -->
        <div style="background-color: #2563eb; padding: 30px 20px; text-align: center;">
            <h1 style="color: #ffffff; margin: 0; font-size: 26px; letter-spacing: 1px;">EasilyTravelFly</h1>
        </div>
        
        <!-- Body Konten -->
        <div style="padding: 35px 30px;">
            <h2 style="color: #333333; font-size: 22px; margin-top: 0;">Pembayaran Berhasil! 🎉</h2>
            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                Yth. <b>{{ $booking->user->name }}</b>,<br><br>
                Terima kasih telah mempercayakan perjalanan Anda bersama EasilyTravelFly. Kami ingin menginformasikan bahwa pembayaran untuk pesanan tiket pesawat Anda telah <b>berhasil diverifikasi</b>.
            </p>

            <!-- Kotak Struk Pesanan -->
            <div style="background-color: #f8fafc; border-left: 5px solid #2563eb; padding: 20px; margin: 30px 0; border-radius: 4px;">
                <p style="margin: 0 0 8px 0; color: #64748b; font-size: 13px; font-weight: bold; text-transform: uppercase;">KODE BOOKING</p>
                <p style="margin: 0 0 20px 0; color: #1e293b; font-size: 22px; font-weight: bold; letter-spacing: 1px;">{{ $booking->booking_code }}</p>
                
                <table style="width: 100%; border-collapse: collapse;">
                    <tr>
                        <td style="padding: 6px 0; color: #555555; font-size: 15px;">Status:</td>
                        <td style="padding: 6px 0; color: #16a34a; font-size: 15px; font-weight: bold; text-align: right;">LUNAS</td>
                    </tr>
                    <tr>
                        <td style="padding: 6px 0; color: #555555; font-size: 15px;">Total Pembayaran:</td>
                        <td style="padding: 6px 0; color: #1e293b; font-size: 16px; font-weight: bold; text-align: right;">Rp {{ number_format($booking->total_price, 0, ',', '.') }}</td>
                    </tr>
                </table>
            </div>

            <p style="color: #555555; font-size: 16px; line-height: 1.6;">
                <b>Langkah Selanjutnya:</b><br>
                Saat ini pesanan Anda sedang kami proses. E-Ticket (Tiket Elektronik) Anda akan segera diterbitkan dan dapat diunduh langsung melalui menu Dashboard di akun Anda.
            </p>

            <!-- Tombol Aksi -->
            <div style="text-align: center; margin: 40px 0 15px 0;">
                <a href="{{ url('/dashboard') }}" style="background-color: #2563eb; color: #ffffff; padding: 14px 30px; text-decoration: none; font-weight: bold; border-radius: 6px; font-size: 16px; display: inline-block;">Masuk ke Dashboard</a>
            </div>
        </div>

        <!-- Footer / Keterangan Sistem -->
        <div style="background-color: #f8fafc; padding: 25px 20px; text-align: center; border-top: 1px solid #e2e8f0;">
            <p style="color: #64748b; font-size: 13px; margin: 0 0 10px 0;">
                Butuh bantuan? Silakan hubungi layanan pelanggan kami melalui website.
            </p>
            <p style="color: #94a3b8; font-size: 12px; margin: 0; line-height: 1.5;">
                <i>Email ini dibuat secara otomatis oleh sistem EasilyTravelFly.<br>Mohon untuk tidak membalas (no-reply) ke alamat email ini.</i>
            </p>
        </div>
        
    </div>
</body>
</html>