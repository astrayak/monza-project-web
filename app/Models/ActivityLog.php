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
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    public static function record(?Admin $admin, string $action, ?string $ip = null): void
    {
        if (! $admin) {
            return;
        }

        static::create([
            'admin_id' => $admin->id,
            'admin_name' => $admin->name,
            'admin_email' => $admin->email,
            'action' => $action,
            'ip' => $ip ?? (app()->runningInConsole() ? null : request()->ip()),
            'created_at' => now(),
        ]);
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
