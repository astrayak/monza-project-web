<?php

$rawAdminPath = trim((string) env('ADMIN_PATH', '_superadmin'), " \t\n\r\0\x0B\"'");

// Bila ADMIN_PATH diisi URL lengkap (mis. https://domain/_syssuperadmin), ambil path-nya saja.
if (str_contains($rawAdminPath, '://')) {
    $rawAdminPath = (string) parse_url($rawAdminPath, PHP_URL_PATH);
}

$adminPath = trim($rawAdminPath, " \t\n\r\0\x0B\"'/");

return [

    /*
    | Path panel admin. Tidak ada tautan ke path ini dari halaman publik.
    | Ubah lewat ADMIN_PATH di .env bila ingin alamat lain.
    */
    'path' => $adminPath !== '' ? $adminPath : '_syssuperadmin',

    /*
    | Menit tanpa aktivitas sebelum sesi admin berakhir otomatis dan dicatat di log.
    */
    'idle_minutes' => (int) env('ADMIN_IDLE_MINUTES', 30),

];
