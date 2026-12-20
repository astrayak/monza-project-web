<?php

namespace App\Http\Middleware;

use App\Models\ActivityLog;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Catat sesi admin yang berakhir karena tidak aktif (idle).
 */
class TrackAdminActivity
{
    public function handle(Request $request, Closure $next): Response
    {
        $admin = Auth::guard('admin')->user();

        if (! $admin) {
            return $next($request);
        }

        $now = time();
        $last = $request->session()->get('admin_last_seen');
        $limit = max(1, (int) config('admin.idle_minutes', 30)) * 60;

        if ($last !== null && ($now - $last) > $limit && ! $request->routeIs('admin.logout')) {
            ActivityLog::record($admin, 'idle', $request->ip(), $request->userAgent());

            Auth::guard('admin')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            $locale = in_array(request()->cookie('locale'), ['id', 'en'], true) ? request()->cookie('locale') : 'id';

            return redirect()->route('admin.login')->with('status', $locale === 'en'
                ? 'Your session ended because you were inactive.'
                : 'Sesi berakhir karena kamu tidak aktif.');
        }

        $request->session()->put('admin_last_seen', $now);

        return $next($request);
    }
}
