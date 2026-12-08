<?php

namespace App\Casts;

use Illuminate\Contracts\Database\Eloquent\CastsAttributes;
use Illuminate\Support\Facades\Crypt;

/**
 * Cast kolom sensitif (nomor identitas penumpang) ke bentuk terenkripsi di
 * database. Nilai difraksikan otomatis saat dibaca melalui model tanpa
 * mengubah histori transaksi (booking, payment attempt, log tetap utuh).
 */
class EncryptedField implements CastsAttributes
{
    public function get($model, string $key, $value, array $attributes)
    {
        if (is_null($value) || $value === '') {
            return $value;
        }

        try {
            return Crypt::decryptString($value);
        } catch (\Throwable $e) {
            // Jika tidak dapat didekripsi (mis. kunci berubah), kembalikan
            // nilai mentah agar data tidak hilang sepenuhnya.
            return $value;
        }
    }

    public function set($model, string $key, $value, array $attributes)
    {
        if (is_null($value)) {
            return $value;
        }

        return Crypt::encryptString($value);
    }
}
