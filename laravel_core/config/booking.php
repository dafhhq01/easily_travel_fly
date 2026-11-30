<?php

return [

    /*
    |--------------------------------------------------------------------------
    * Batas waktu penahanan kursi (seat hold) sebelum pembayaran lunas.
    |--------------------------------------------------------------------------
    *
    * Kursi yang ditahan saat booking dibuat akan otomatis dilepaskan setelah
    * batas waktu ini jika pembayaran belum dilakukan.
    */

    'seat_hold_minutes' => env('SEAT_HOLD_MINUTES', 15),

];
