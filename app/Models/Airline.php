<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    // Daftarkan kolom yang boleh diisi secara massal
    protected $fillable = [
        'name',
        'iata_code',
        'logo_path', // tambahkan jika nanti form-mu ada upload logo
        'is_active',
    ];
}