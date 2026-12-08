<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Pembayaran (Menit)
    |--------------------------------------------------------------------------
    | Booking dengan status pending_payment yang melewati durasi ini akan
    | otomatis kedaluwarsa agar slot jadwal kembali tersedia.
    */
    'payment_expiry_minutes' => (int) env('COURTEASE_PAYMENT_EXPIRY_MINUTES', 120),

    /*
    |--------------------------------------------------------------------------
    | Batas Waktu Pembatalan Pelanggan (Jam sebelum jadwal main)
    |--------------------------------------------------------------------------
    | Pelanggan dapat membatalkan booking sebelum melewati batas jam ini,
    | atau kapan saja selama status masih pending_payment.
    */
    'cancellation_cutoff_hours' => (int) env('COURTEASE_CANCEL_CUTOFF_HOURS', 6),

    /*
    |--------------------------------------------------------------------------
    | Durasi Maksimal Per Booking (Jam)
    |--------------------------------------------------------------------------
    */
    'max_booking_hours' => (int) env('COURTEASE_MAX_BOOKING_HOURS', 6),
];
