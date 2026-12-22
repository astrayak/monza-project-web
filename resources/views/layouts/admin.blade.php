@php
    $adminUser = auth('admin')->user();
    $siteName = setting('site_name', 'Monza Project');
    $locale = app()->getLocale();
    $i18n = [];
    if ($locale === 'en' && is_file(lang_path('en.json'))) {
        $decoded = json_decode((string) file_get_contents(lang_path('en.json')), true);
        $i18n = is_array($decoded) ? $decoded : [];
    }
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" data-theme="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#07072f">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="admin-translate-url" content="{{ route('admin.translate') }}">
    <title>@yield('title', 'Dashboard') — Panel Admin {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=4" sizes="any">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/brand/favicon-96.png') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=13">
    <script>
        (function () {
            try {
                var theme = window.localStorage.getItem("monza-admin-theme");
                if (theme === "dark" || theme === "light") document.documentElement.setAttribute("data-theme", theme);
            } catch (e) {}
        })();
    </script>
</head>
<body class="admin-body">
    <a class="skip-link" href="#adminContent">{{ __('Lewati ke konten') }}</a>

    <div class="admin-shell">
        <aside class="admin-sidebar" id="adminSidebar" aria-label="{{ __('Navigasi panel admin') }}">
            <div class="sidebar-head">
                <a href="{{ route('admin.dashboard') }}" class="sidebar-brand" aria-label="{{ __('Dashboard Panel Admin') }}">
                    <img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ $siteName }}" width="1600" height="1219">
                    <span class="sidebar-brand-tag">Studio Panel</span>
                </a>
                <button type="button" class="sidebar-close" id="sidebarClose" aria-label="{{ __('Tutup menu admin') }}">
                    {!! icon_svg('close') !!}
                </button>
            </div>

            <nav class="sidebar-nav">
                <p class="sidebar-label">{{ __('Ringkasan') }}</p>
                <a href="{{ route('admin.dashboard') }}" class="sidebar-link {{ request()->routeIs('admin.dashboard') ? 'is-active' : '' }}" @if(request()->routeIs('admin.dashboard')) aria-current="page" @endif>
                    {!! icon_svg('grid') !!}<span>Dashboard</span>
                </a>
                <a href="{{ route('admin.activity-log.index') }}" class="sidebar-link {{ request()->routeIs('admin.activity-log.*') ? 'is-active' : '' }}">
                    {!! icon_svg('activity') !!}<span>{{ __('Log Aktivitas') }}</span>
                </a>

                <p class="sidebar-label">{{ __('Konten Situs') }}</p>
                <a href="{{ route('admin.services.index') }}" class="sidebar-link {{ request()->routeIs('admin.services.*') ? 'is-active' : '' }}">
                    {!! icon_svg('sparkles') !!}<span>{{ __('Layanan') }}</span><span class="nav-count">{{ $adminNavCounts['services'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.projects.index') }}" class="sidebar-link {{ request()->routeIs('admin.projects.*') ? 'is-active' : '' }}">
                    {!! icon_svg('image') !!}<span>{{ __('Proyek & Galeri') }}</span><span class="nav-count">{{ $adminNavCounts['projects'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.testimonials.index') }}" class="sidebar-link {{ request()->routeIs('admin.testimonials.*') ? 'is-active' : '' }}">
                    {!! icon_svg('message') !!}<span>{{ __('Testimoni') }}</span><span class="nav-count">{{ $adminNavCounts['testimonials'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.steps.index') }}" class="sidebar-link {{ request()->routeIs('admin.steps.*') ? 'is-active' : '' }}">
                    {!! icon_svg('layout') !!}<span>{{ __('Langkah Kerja') }}</span><span class="nav-count">{{ $adminNavCounts['steps'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.stats.index') }}" class="sidebar-link {{ request()->routeIs('admin.stats.*') ? 'is-active' : '' }}">
                    {!! icon_svg('bolt') !!}<span>{{ __('Statistik') }}</span><span class="nav-count">{{ $adminNavCounts['stats'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.marquee-items.index') }}" class="sidebar-link {{ request()->routeIs('admin.marquee-items.*') ? 'is-active' : '' }}">
                    {!! icon_svg('activity') !!}<span>{{ __('Teks Slider') }}</span><span class="nav-count">{{ $adminNavCounts['marquee_items'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.footer-links.index') }}" class="sidebar-link {{ request()->routeIs('admin.footer-links.*') ? 'is-active' : '' }}">
                    {!! icon_svg('link') !!}<span>{{ __('Menu Footer') }}</span><span class="nav-count">{{ $adminNavCounts['footer_links'] ?? 0 }}</span>
                </a>

                <p class="sidebar-label">{{ __('Pengaturan') }}</p>
                <a href="{{ route('admin.settings.edit') }}" class="sidebar-link {{ request()->routeIs('admin.settings.*') ? 'is-active' : '' }}">
                    {!! icon_svg('palette') !!}<span>{{ __('Tampilan & Konten') }}</span>
                </a>
                <a href="{{ route('admin.admin-users.index') }}" class="sidebar-link {{ request()->routeIs('admin.admin-users.*') ? 'is-active' : '' }}">
                    {!! icon_svg('users') !!}<span>{{ __('Data Admin') }}</span><span class="nav-count">{{ $adminNavCounts['admins'] ?? 0 }}</span>
                </a>
                <a href="{{ route('admin.profile.edit') }}" class="sidebar-link {{ request()->routeIs('admin.profile.*') ? 'is-active' : '' }}">
                    {!! icon_svg('user') !!}<span>{{ __('Akun Saya') }}</span>
                </a>
            </nav>

            <div class="sidebar-foot">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="sidebar-view">
                    {!! icon_svg('eye') !!}<span>{{ __('Lihat Situs') }}</span>{!! icon_svg('arrow-up-right') !!}
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="sidebar-logout">
                        {!! icon_svg('logout') !!}<span>{{ __('Keluar dari Panel') }}</span>
                    </button>
                </form>
            </div>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop" hidden></div>

        <div class="admin-main">
            <header class="admin-topbar">
                <button type="button" class="sidebar-toggle" id="sidebarToggle" aria-label="{{ __('Buka menu admin') }}" aria-controls="adminSidebar" aria-expanded="false">
                    {!! icon_svg('menu') !!}
                </button>

                <div class="topbar-title">
                    <span class="topbar-eyebrow">@yield('eyebrow', 'Panel Admin')</span>
                    <h1>@yield('title', 'Dashboard')</h1>
                </div>

                <div class="topbar-actions">
                    @yield('actions')

                    <div class="lang-switch admin-lang" role="group" aria-label="{{ __('Bahasa') }}">
                        <a href="{{ route('locale.switch', 'id') }}" class="lang-opt {{ $locale === 'id' ? 'is-active' : '' }}">ID</a>
                        <a href="{{ route('locale.switch', 'en') }}" class="lang-opt {{ $locale === 'en' ? 'is-active' : '' }}">EN</a>
                    </div>

                    <button type="button" class="topbar-icon" id="themeToggle" aria-label="{{ __('Mode gelap') }}" title="{{ __('Mode gelap') }}">
                        <span class="theme-icon theme-icon--sun">{!! icon_svg('sun') !!}</span>
                        <span class="theme-icon theme-icon--moon">{!! icon_svg('moon') !!}</span>
                    </button>

                    <div class="topbar-user" title="{{ $adminUser?->email }}">
                        <span class="user-avatar" aria-hidden="true">
                            @if($adminUser?->avatar)
                                <img src="{{ media_url($adminUser->avatar) }}" alt="">
                            @else
                                {{ initials($adminUser?->name ?? 'Admin') }}
                            @endif
                        </span>
                        <span class="user-meta">
                            <strong>{{ $adminUser?->name ?? 'Admin' }}</strong>
                            <small>{{ $adminUser?->email }}</small>
                        </span>
                    </div>
                </div>
            </header>

            <main class="admin-content" id="adminContent">
                @include('admin.partials.flash')
                @yield('content')
            </main>

            <footer class="admin-footer">
                <span>© {{ date('Y') }} {{ $siteName }}. {{ __('Dibuat oleh') }} {{ $siteName }}</span>
                <span>{{ __('Halaman internal · tidak diindeks mesin pencari') }}</span>
            </footer>
        </div>
    </div>

    <script>
        window.MONZA_LOCALE = @json($locale);
        window.MONZA_I18N = @json((object) $i18n);
    </script>
    <script src="{{ asset('js/admin.js') }}?v=17" defer></script>
</body>
</html>
