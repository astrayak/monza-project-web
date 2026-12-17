<?php

use App\Models\Admin;

return [

    /*
    |--------------------------------------------------------------------------
    | Autentikasi Panel Admin
    |--------------------------------------------------------------------------
    | Situs publik tidak memiliki fitur login atau pendaftaran pengguna.
    | Satu-satunya guard adalah "admin" dengan tabel admins tersendiri.
    */

    'defaults' => [
        'guard' => 'admin',
        'passwords' => 'admins',
    ],

    'guards' => [
        'admin' => [
            'driver' => 'session',
            'provider' => 'admins',
        ],
    ],

    'providers' => [
        'admins' => [
            'driver' => 'eloquent',
            'model' => Admin::class,
        ],
    ],

    'passwords' => [
        'admins' => [
            'provider' => 'admins',
            'table' => 'password_reset_tokens',
            'expire' => 60,
            'throttle' => 60,
        ],
    ],

    'password_timeout' => 10800,

];
