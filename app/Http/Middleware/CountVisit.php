<?php

namespace App\Http\Middleware;

use App\Models\Visit;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CountVisit
{
    /**
     * Catat kunjungan setelah respons terkirim agar tidak memperlambat halaman.
     */
    public function handle(Request $request, Closure $next): Response
    {
        return $next($request);
    }

    public function terminate(Request $request, Response $response): void
    {
        // Hanya catat kunjungan beranda, bukan robots.txt/sitemap/locale.
        if (! $request->isMethod('GET') || ! $request->routeIs('home')) {
            return;
        }

        $path = trim(config('admin.path', '_superadmin'), '/');
        if ($path !== '' && ($request->is($path) || $request->is($path.'/*'))) {
            return;
        }

        try {
            Visit::record();
        } catch (\Throwable) {
            // Pencatatan kunjungan tidak boleh mengganggu pengunjung.
        }
    }
}
