<?php

namespace App\Http\Controllers;

use Illuminate\Http\Response;

class SeoController extends Controller
{
    public function robots(): Response
    {
        $adminPath = trim((string) config('admin.path', '_superadmin'), '/');

        $lines = [
            'User-agent: *',
            'Allow: /',
        ];

        if ($adminPath !== '') {
            $lines[] = 'Disallow: /'.$adminPath;
        }

        $lines[] = '';
        $lines[] = 'Sitemap: '.url('/sitemap.xml');

        return response(implode("\n", $lines)."\n", 200, [
            'Content-Type' => 'text/plain; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }

    public function sitemap(): Response
    {
        $url = url('/');
        $lastmod = now()->toAtomString();

        $xml = '<?xml version="1.0" encoding="UTF-8"?>'."\n"
            .'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n"
            .'  <url>'."\n"
            .'    <loc>'.e($url).'</loc>'."\n"
            .'    <lastmod>'.e($lastmod).'</lastmod>'."\n"
            .'    <changefreq>weekly</changefreq>'."\n"
            .'    <priority>1.0</priority>'."\n"
            .'  </url>'."\n"
            .'</urlset>'."\n";

        return response($xml, 200, [
            'Content-Type' => 'application/xml; charset=UTF-8',
            'Cache-Control' => 'public, max-age=3600',
        ]);
    }
}
