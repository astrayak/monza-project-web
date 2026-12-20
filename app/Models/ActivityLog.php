<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'admin_id',
        'admin_name',
        'admin_email',
        'action',
        'ip',
        'device',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public static function record(?Admin $admin, string $action, ?string $ip = null, ?string $userAgent = null): void
    {
        if (! $admin) {
            return;
        }

        $agent = $userAgent;

        if ($agent === null || trim($agent) === '') {
            if (! app()->runningInConsole()) {
                $agent = request()->userAgent()
                    ?: request()->header('User-Agent')
                    ?: ($_SERVER['HTTP_USER_AGENT'] ?? null);
            }
        }

        static::create([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
            'action' => $action,
            'ip' => $ip ?? (app()->runningInConsole() ? null : request()->ip()),
            'device' => self::deviceFromAgent($agent) ?? 'Perangkat tidak diketahui',
            'created_at' => now(),
        ]);
    }

    /**
     * Ubah User-Agent menjadi keterangan perangkat yang mudah dibaca.
     */
    public static function deviceFromAgent(?string $agent): ?string
    {
        $agent = trim((string) $agent);

        if ($agent === '') {
            return null;
        }

        if (str_contains($agent, 'bot') || str_contains($agent, 'Bot') || str_contains($agent, 'crawler')) {
            return 'Bot / crawler';
        }

        $browser = match (true) {
            str_contains($agent, 'Edg/') => 'Edge',
            str_contains($agent, 'OPR/') || str_contains($agent, 'Opera') => 'Opera',
            str_contains($agent, 'Chrome/') || str_contains($agent, 'CriOS/') => 'Chrome',
            str_contains($agent, 'Firefox/') || str_contains($agent, 'FxiOS/') => 'Firefox',
            str_contains($agent, 'Safari/') => 'Safari',
            str_contains($agent, 'curl/') => 'curl',
            default => 'Browser lain',
        };

        $os = match (true) {
            str_contains($agent, 'Windows') => 'Windows',
            str_contains($agent, 'Android') => 'Android',
            str_contains($agent, 'iPhone') || str_contains($agent, 'iPad') || str_contains($agent, 'iPod') => 'iOS',
            str_contains($agent, 'Mac OS X') || str_contains($agent, 'Macintosh') => 'macOS',
            str_contains($agent, 'Linux') => 'Linux',
            default => 'Sistem lain',
        };

        $type = match (true) {
            (bool) preg_match('/iPad|Tablet/i', $agent) => 'Tablet',
            (bool) preg_match('/Mobile|Android|iPhone|iPod/i', $agent) => 'Ponsel',
            default => 'Desktop',
        };

        return $browser.' · '.$os.' · '.$type;
    }

    public function actionLabel(): string
    {
        return match ($this->action) {
            'login' => __('Masuk'),
            'logout' => __('Keluar'),
            'idle' => __('Tidak aktif'),
            default => $this->action,
        };
    }

    public function actionIcon(): string
    {
        return match ($this->action) {
            'login' => 'logout',
            'logout' => 'logout',
            'idle' => 'clock',
            default => 'user',
        };
    }
}
