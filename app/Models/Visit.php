<?php

namespace App\Models;

use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class Visit
{
    public const CACHE_KEY = 'monza.visits.summary';

    /**
     * Catat satu kunjungan halaman publik untuk hari ini.
     */
    public static function record(): void
    {
        $today = now()->toDateString();

        try {
            $updated = DB::table('visits')->where('date', $today)->increment('views');

            if (! $updated) {
                DB::table('visits')->insert([
                    'date' => $today,
                    'views' => 1,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        } catch (QueryException) {
            // Balapan dua pengunjung pertama di hari yang sama: cukup tambah satu.
            try {
                DB::table('visits')->where('date', $today)->increment('views');
            } catch (QueryException) {
                // Jangan gagalkan halaman hanya karena pencatatan kunjungan.
            }
        }

        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Ringkasan kunjungan: hari ini, minggu ini, bulan ini, dan total.
     *
     * @return array{today: int, week: int, month: int, total: int}
     */
    public static function summary(): array
    {
        try {
            return Cache::remember(self::CACHE_KEY, 60, function () {
                $now = now();
                $row = DB::table('visits')->selectRaw(
                    'COALESCE(SUM(CASE WHEN date = ? THEN views ELSE 0 END), 0) AS today,
                     COALESCE(SUM(CASE WHEN date >= ? THEN views ELSE 0 END), 0) AS week,
                     COALESCE(SUM(CASE WHEN date >= ? THEN views ELSE 0 END), 0) AS month,
                     COALESCE(SUM(views), 0) AS total',
                    [
                        $now->toDateString(),
                        $now->copy()->startOfWeek()->toDateString(),
                        $now->copy()->startOfMonth()->toDateString(),
                    ]
                )->first();

                return [
                    'today' => (int) ($row->today ?? 0),
                    'week' => (int) ($row->week ?? 0),
                    'month' => (int) ($row->month ?? 0),
                    'total' => (int) ($row->total ?? 0),
                ];
            });
        } catch (\Throwable) {
            return ['today' => 0, 'week' => 0, 'month' => 0, 'total' => 0];
        }
    }
}
