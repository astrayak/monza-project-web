<?php

namespace App\Http\Controllers;

use App\Models\MarqueeItem;
use App\Models\Project;
use App\Models\Service;
use App\Models\Stat;
use App\Models\Step;
use App\Models\Testimonial;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        // Data beranda di-cache agar halaman cepat dibuka; cache dibersihkan
        // otomatis setiap admin menyimpan atau menghapus konten.
        $data = Cache::remember(\App\Providers\AppServiceProvider::HOME_CACHE_KEY, 600, function () {
            $services = Service::active()->ordered()->with('media')->get();
            $marqueeItems = MarqueeItem::active()->ordered()->get();
            $projects = Project::active()->ordered()->get();
            $testimonials = Testimonial::active()->ordered()->get();
            $steps = Step::active()->ordered()->get();
            $stats = Stat::active()->ordered()->get();
            $categories = $projects->pluck('category')->filter()->unique()->values();

            return [
                'services' => $services,
                'projects' => $projects,
                'testimonials' => $testimonials,
                'steps' => $steps,
                'stats' => $stats,
                'categories' => $categories,
                'marqueeItems' => $marqueeItems,
            ];
        });

        return view('home', $data);
    }
}
