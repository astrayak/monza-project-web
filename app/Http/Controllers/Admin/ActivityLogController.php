<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(): View
    {
        $logs = ActivityLog::query()->latest('id')->paginate(30);

        // Pasangkan setiap sesi berakhir (keluar / tidak aktif) dengan waktu masuk terakhir.
        $sessions = [];
        $endingIds = $logs->getCollection()
            ->filter(fn (ActivityLog $log) => in_array($log->action, ['logout', 'idle'], true))
            ->pluck('admin_id')
            ->filter()
            ->unique()
            ->values();

        if ($endingIds->isNotEmpty()) {
            $logins = ActivityLog::query()
                ->where('action', 'login')
                ->whereIn('admin_id', $endingIds)
                ->orderByDesc('created_at')
                ->get();

            foreach ($logs->getCollection() as $log) {
                if (! in_array($log->action, ['logout', 'idle'], true)) {
                    continue;
                }

                $login = $logins->first(function (ActivityLog $candidate) use ($log) {
                    return (int) $candidate->admin_id === (int) $log->admin_id
                        && $candidate->created_at !== null
                        && $log->created_at !== null
                        && $candidate->created_at->lessThanOrEqualTo($log->created_at);
                });

                if ($login) {
                    $minutes = (int) max(0, $login->created_at->diffInMinutes($log->created_at));
                    $sessions[$log->id] = [
                        'minutes' => $minutes,
                        'login_at' => $login->created_at,
                    ];
                }
            }
        }

        return view('admin.activity-log.index', compact('logs', 'sessions'));
    }
}
