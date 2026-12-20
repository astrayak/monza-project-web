<?php

return [

    /*
    | Path panel admin. Tidak ada tautan ke path ini dari halaman publik.
    | Ubah lewat ADMIN_PATH di .env bila ingin alamat lain.
    */
    'path' => trim((string) env('ADMIN_PATH', '_superadmin'), " \t\n\r\0\x0B\"'/"),

    /*
    | Menit tanpa aktivitas sebelum sesi admin berakhir otomatis dan dicatat di log.
    */
    'idle_minutes' => (int) env('ADMIN_IDLE_MINUTES', 30),

];
