<?php

/*
|--------------------------------------------------------------------------
| Titik masuk Vercel
|--------------------------------------------------------------------------
| Vercel menjalankan folder api/ sebagai fungsi serverless. File ini
| meneruskan semua permintaan ke public/index.php milik Laravel.
| Folder /tmp adalah satu-satunya folder yang bisa ditulis di Vercel,
| jadi hasil kompilasi view disimpan di sana.
*/

if (! is_dir('/tmp/views')) {
    @mkdir('/tmp/views', 0755, true);
}

require __DIR__.'/../public/index.php';
