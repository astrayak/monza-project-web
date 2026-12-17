<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Project;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;
use App\Models\Visit;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $counts = [
            'services' => Service::count(),
            'projects' => Project::count(),
            'testimonials' => Testimonial::count(),
            'steps' => Step::count(),
            'stats' => Stat::count(),
        ];

        $recentProjects = Project::query()->latest('updated_at')->take(4)->get();
        $recentTestimonials = Testimonial::query()->latest('updated_at')->take(3)->get();
        $whatsappIsExample = (string) setting('whatsapp_number', '') === '6281234567890';
        $activityLogs = ActivityLog::query()->latest('id')->take(10)->get();
        $visitStats = Visit::summary();

        return view('admin.dashboard', compact('counts', 'recentProjects', 'recentTestimonials', 'activityLogs', 'whatsappIsExample', 'visitStats'));
    }
}
