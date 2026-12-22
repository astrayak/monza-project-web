@php
    $siteName = setting('site_name', 'Monza Project');
    $hexColor = function (string $key, string $fallback): string {
        $value = (string) setting($key, $fallback);
        return preg_match('/^#[0-9a-fA-F]{6}$/', $value) ? $value : $fallback;
    };
    $accent = $hexColor('accent_color', '#c8f31d');
    $base = $hexColor('base_color', '#05052a');
    $ink = $hexColor('text_color', '#f5f6ee');
    $card = $hexColor('card_color', '#13133d');
    $card2 = $hexColor('card_color_2', '#1c1c50');
    $secondary = $hexColor('secondary_color', '#36e0ff');
    $paper = $hexColor('paper_color', '#f1f2e9');
    $paperInk = $hexColor('paper_ink_color', '#08082c');
    $inkRgb = implode(', ', [hexdec(substr($ink, 1, 2)), hexdec(substr($ink, 3, 2)), hexdec(substr($ink, 5, 2))]);
    $themeVars = implode('; ', [
        '--accent: '.$accent,
        '--base: '.$base,
        '--ink: '.$ink,
        '--ink-rgb: '.$inkRgb,
        '--ink-soft: rgba('.$inkRgb.', 0.74)',
        '--ink-mute: rgba('.$inkRgb.', 0.52)',
        '--line: rgba('.$inkRgb.', 0.12)',
        '--line-strong: rgba('.$inkRgb.', 0.24)',
        '--surface: '.$card,
        '--surface-2: '.$card2,
        '--accent-2: '.$secondary,
        '--paper: '.$paper,
        '--paper-ink: '.$paperInk,
    ]);
    $logo = (string) setting('logo', 'images/brand/logo-light.png');
    $metaTitle = setting_t('meta_title', $siteName);
    $metaDescription = setting_t('meta_description', setting_t('site_tagline', ''));
    $sameAs = array_values(array_filter([setting('instagram_url'), setting('tiktok_url')]));
    $instagramUrl = trim((string) setting('instagram_url', ''));
    $tiktokUrl = trim((string) setting('tiktok_url', ''));
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => 'ProfessionalService',
        'name' => $siteName,
        'url' => url('/'),
        'description' => $metaDescription,
        'sameAs' => $sameAs,
    ];
    if ($logo !== '') { $schema['logo'] = media_url($logo); }
    $schemaEmail = trim((string) setting('email', ''));
    if ($schemaEmail !== '') { $schema['email'] = $schemaEmail; }
    $schemaPhone = whatsapp_display();
    if ($schemaPhone !== '') { $schema['telephone'] = $schemaPhone; }
    $schemaLocation = trim((string) setting('location', ''));
    if ($schemaLocation !== '') { $schema['address'] = ['@type' => 'PostalAddress', 'addressCountry' => 'ID', 'addressLocality' => $schemaLocation]; }
    $schema['contactPoint'] = ['@type' => 'ContactPoint', 'contactType' => 'customer service', 'url' => whatsapp_url(), 'availableLanguage' => ['id', 'en']];
    $locale = app()->getLocale();
    $footerLinks = collect();
    try {
        $footerLinks = \Illuminate\Support\Facades\Cache::remember('monza.footer_links', 600, function () {
            return \App\Models\FooterLink::active()->ordered()->get();
        });
    } catch (\Throwable) {
        $footerLinks = collect();
    }
    $visitTotal = 0;
    try {
        $visitTotal = \App\Models\Visit::summary()['total'];
    } catch (\Throwable) {
        $visitTotal = 0;
    }
    $navItems = [];
    if (setting_on('show_about', true)) {
        $navItems[] = ['href' => '#tentang', 'label' => setting_t('label_nav_about', __('Tentang'))];
    }
    if (setting_on('show_services', true)) {
        $navItems[] = ['href' => '#layanan', 'label' => setting_t('label_nav_services', __('Layanan'))];
    }
    if (setting_on('show_projects', true)) {
        $navItems[] = ['href' => '#proyek', 'label' => setting_t('label_nav_projects', __('Proyek'))];
    }
    if (setting_on('show_process', true)) {
        $navItems[] = ['href' => '#cara-kerja', 'label' => setting_t('label_nav_process', __('Cara Kerja'))];
    }
    if (setting_on('show_testimonials', true)) {
        $navItems[] = ['href' => '#testimoni', 'label' => setting_t('label_nav_testimonials', __('Testimoni'))];
    }
    if (setting_on('show_contact', true)) {
        $navItems[] = ['href' => '#kontak', 'label' => setting_t('label_nav_contact', __('Kontak'))];
    }
    $copyrightText = str_replace(
        ['{year}', '{site}'],
        [date('Y'), $siteName],
        (string) setting_t('label_footer_copyright', '© {year} {site}. '.setting_t('label_footer_made_by', 'Dibuat oleh').' {site}')
    );
@endphp
<!DOCTYPE html>
<html lang="{{ $locale }}" style="{{ $themeVars }};">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $metaTitle)</title>
    <meta name="description" content="{{ $metaDescription }}">
    <meta name="theme-color" content="{{ $base }}">
    <meta name="robots" content="index, follow">
    <meta name="google-site-verification" content="T4BhjvsFxErWzmm9MbYWQK1txNI9hPqmechVMh0aA6A">
    @php $googleVerification = trim((string) setting('seo_google_verification', '')); @endphp
    @if($googleVerification !== '')
        <meta name="google-site-verification" content="{{ $googleVerification }}">
    @endif
    <link rel="canonical" href="{{ url()->current() }}">

    <meta property="og:type" content="website">
    <meta property="og:locale" content="{{ $locale === 'en' ? 'en_US' : 'id_ID' }}">
    <meta property="og:site_name" content="{{ $siteName }}">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDescription }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:image" content="{{ asset('images/demo/nyalakan-senja.jpg') }}">
    <meta name="twitter:card" content="summary_large_image">

    <link rel="icon" href="{{ asset('favicon.ico') }}?v=4" sizes="any">
    <link rel="icon" type="image/png" sizes="64x64" href="{{ asset('images/brand/favicon-64.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/brand/favicon-96.png') }}?v=4">
    <link rel="icon" type="image/png" sizes="144x144" href="{{ asset('images/brand/favicon-144.png') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}?v=4">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}?v=10">
    <noscript><style>.preloader { display: none !important; }</style></noscript>
    <script>document.documentElement.classList.add('js');</script>
    <script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
</head>
<body>
    @if(setting_on('show_preloader', true))
    <div class="preloader" id="preloader">
        <div class="preloader-stage">
            <div class="preloader-word" aria-label="Monza Project">
                @foreach(str_split('MONZAPROJECT') as $letter)
                    <span>{{ $letter }}</span>
                    @if($letter === 'A')<span class="space"></span>@endif
                @endforeach
            </div>
            <div class="preloader-shark">
                <svg viewBox="0 0 660 320" aria-hidden="true">
                    <defs>
                        <linearGradient id="monzaSharkBody" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#ffffff"/>
                            <stop offset="0.55" stop-color="#eef1ff"/>
                            <stop offset="1" stop-color="#c3c8e6"/>
                        </linearGradient>
                        <linearGradient id="monzaSharkJaw" x1="0" y1="0" x2="0" y2="1">
                            <stop offset="0" stop-color="#e9ecff"/>
                            <stop offset="1" stop-color="#b4b9da"/>
                        </linearGradient>
                        <linearGradient id="monzaSharkMouth" x1="0" y1="0" x2="1" y2="1">
                            <stop offset="0" stop-color="#09092e"/>
                            <stop offset="1" stop-color="#23124a"/>
                        </linearGradient>
                    </defs>

                    <g class="shark-speed" fill="none" stroke="#eef1ff" stroke-width="4" stroke-linecap="round" opacity="0.35">
                        <path d="M24 118 L78 118"/>
                        <path d="M10 164 L66 164"/>
                        <path d="M30 210 L80 210"/>
                    </g>

                    <g class="shark-tail" id="sharkTail">
                        <path d="M64 160 L8 90 L38 148 L14 222 L68 176 Z" fill="url(#monzaSharkBody)"/>
                    </g>

                    <path class="shark-mouth" d="M300 132 L632 132 L622 214 C520 178 420 178 306 190 Z" fill="url(#monzaSharkMouth)"/>

                    <path class="shark-top" d="M62 138 C132 114 178 94 208 62 L236 12 L272 72 C338 64 402 78 458 98 L632 126 L632 140 L600 140 L592 182 L574 140 L548 140 L540 184 L522 142 L496 142 L488 186 L470 144 L444 144 L436 190 L418 146 L392 146 L386 192 L368 148 L312 148 L312 134 Z" fill="url(#monzaSharkBody)"/>

                    <g class="shark-jaw" id="sharkJaw" transform="rotate(6 300 192)">
                        <path d="M300 208 L362 208 L370 168 L388 210 L414 210 L422 164 L440 212 L466 212 L474 168 L492 214 L518 214 L526 170 L544 216 L570 216 L578 172 L596 218 L632 212 L632 222 C548 248 452 262 360 258 C276 254 190 238 110 200 C92 190 74 180 58 172 Z" fill="url(#monzaSharkJaw)"/>
                    </g>

                    <g fill="none" stroke="#07072f" stroke-width="4" opacity="0.2" stroke-linecap="round">
                        <path d="M252 106 C242 122 242 144 250 162"/>
                        <path d="M274 102 C264 122 264 146 272 166"/>
                        <path d="M296 100 C286 120 286 144 294 164"/>
                    </g>

                    <circle cx="330" cy="96" r="18" fill="#07072f"/>
                    <circle cx="337" cy="90" r="4" fill="#ffffff" opacity="0.75"/>
                    <path d="M334 82 L318 104 L329 104 L323 118 L344 93 L332 93 Z" fill="#c8f31d"/>

                    <g class="shark-bubbles" fill="#36e0ff">
                        <circle cx="598" cy="246" r="5" opacity="0.8"/>
                        <circle cx="622" cy="266" r="3.5" opacity="0.65"/>
                        <circle cx="580" cy="272" r="3" fill="#c8f31d" opacity="0.85"/>
                    </g>
                </svg>
            </div>
            <div class="preloader-crumbs" aria-hidden="true"></div>
            <div class="preloader-hud">
                <span class="preloader-hint">{{ __('Klik di mana saja atau tekan Esc untuk melewati') }}</span>
            </div>
        </div>
    </div>
    @endif

    <a class="skip-link" href="#main">{{ __('Lewati ke konten utama') }}</a>
    <div class="site-progress" aria-hidden="true"><span id="siteProgress"></span></div>

    <header class="site-header" id="siteHeader">
        <div class="container header-inner">
            <a href="{{ route('home') }}" class="brand" aria-label="{{ $siteName }} — {{ __('kembali ke beranda') }}">
                @if($logo !== '')
                    <img src="{{ media_url($logo) }}" alt="{{ $siteName }}" class="brand-logo" width="1600" height="1219">
                @else
                    <span class="brand-fallback">{{ $siteName }}</span>
                @endif
            </a>

            <nav class="nav-pill" aria-label="{{ __('Navigasi utama') }}">
                @foreach($navItems as $item)
                    <a href="{{ $item['href'] }}">{{ $item['label'] }}</a>
                @endforeach
            </nav>

            <div class="header-actions">
                <div class="lang-switch" role="group" aria-label="{{ __('Bahasa') }}">
                    <a href="{{ route('locale.switch', 'id') }}" class="lang-opt {{ $locale === 'id' ? 'is-active' : '' }}" @if($locale === 'id') aria-current="true" @endif>ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="lang-opt {{ $locale === 'en' ? 'is-active' : '' }}" @if($locale === 'en') aria-current="true" @endif>EN</a>
                </div>
                <a href="{{ whatsapp_url() }}" class="btn btn-primary btn-sm header-cta" target="_blank" rel="noopener">
                    {{ setting_t('label_header_cta', __('Mulai Proyek')) }} {!! icon_svg('arrow-up-right') !!}
                </a>
                <button type="button" class="nav-toggle" id="navToggle" aria-controls="mobileNav" aria-expanded="false" aria-label="{{ __('Buka menu navigasi') }}">
                    <span class="nav-toggle-lines" aria-hidden="true"><i></i><i></i></span>
                </button>
            </div>
        </div>

    </header>

    <div class="mobile-nav" id="mobileNav" hidden>
        <nav class="mobile-nav-links" aria-label="{{ __('Navigasi mobile') }}">
            @foreach($navItems as $item)
                <a href="{{ $item['href'] }}"><span>{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span> {{ $item['label'] }}</a>
            @endforeach
        </nav>
        <div class="mobile-nav-actions">
            <a href="{{ whatsapp_url() }}" class="btn btn-primary btn-lg" target="_blank" rel="noopener">
                {!! icon_svg('whatsapp') !!} {{ __('Chat WhatsApp') }}
            </a>
            <div class="lang-switch lang-switch--mobile" role="group" aria-label="{{ __('Bahasa') }}">
                <a href="{{ route('locale.switch', 'id') }}" class="lang-opt {{ $locale === 'id' ? 'is-active' : '' }}">ID</a>
                <a href="{{ route('locale.switch', 'en') }}" class="lang-opt {{ $locale === 'en' ? 'is-active' : '' }}">EN</a>
            </div>
            <div class="mobile-socials">
                @if($instagramUrl !== '')
                    <a href="{{ safe_url($instagramUrl) }}" target="_blank" rel="noopener">{!! icon_svg('instagram') !!} Instagram</a>
                @endif
                @if($tiktokUrl !== '')
                    <a href="{{ safe_url($tiktokUrl) }}" target="_blank" rel="noopener">{!! icon_svg('tiktok') !!} TikTok</a>
                @endif
            </div>
        </div>
    </div>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="container footer-top">
            <div class="footer-brand">
                @if($logo !== '')
                    <img src="{{ media_url($logo) }}" alt="{{ $siteName }}" width="1600" height="1219" loading="lazy">
                @else
                    <span class="brand-fallback">{{ $siteName }}</span>
                @endif
                <p>{{ setting_t('site_tagline', '') }}</p>
                <span class="footer-note">{{ setting_t('footer_note', '') }}</span>
            </div>

            <div class="footer-col">
                <h4>{{ setting_t('label_footer_explore', __('Jelajahi')) }}</h4>
                <ul>
                    @foreach($navItems as $item)
                        <li><a href="{{ $item['href'] }}">{{ $item['label'] }}</a></li>
                    @endforeach
                </ul>
            </div>

            @if(setting_on('show_services', true) && isset($services))
            <div class="footer-col">
                <h4>{{ setting_t('label_footer_services', __('Layanan')) }}</h4>
                <ul>
                    @forelse($services->take(5) as $service)
                        <li><a href="#layanan">{{ $service->tr('title') }}</a></li>
                    @empty
                        <li><a href="#layanan">{{ __('Lihat layanan') }}</a></li>
                    @endforelse
                </ul>
            </div>
            @endif

            <div class="footer-col">
                <h4>{{ setting_t('label_footer_connect', __('Terhubung')) }}</h4>
                <ul>
                    @if($footerLinks->isNotEmpty())
                        @foreach($footerLinks as $link)
                            @php $isExternal = str_starts_with((string) $link->url, 'http'); @endphp
                            <li>
                                <a href="{{ safe_url($link->url) }}" @if($isExternal) target="_blank" rel="noopener" @endif>
                                    {!! icon_svg($link->icon) !!} {{ $link->tr('label') }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        @if(trim((string) setting('whatsapp_number', '')) !== '')
                            <li>
                                <a href="{{ whatsapp_url() }}" target="_blank" rel="noopener">
                                    {!! icon_svg('whatsapp') !!} WhatsApp
                                </a>
                            </li>
                        @endif
                        @if($instagramUrl !== '')
                            <li>
                                <a href="{{ safe_url($instagramUrl) }}" target="_blank" rel="noopener">
                                    {!! icon_svg('instagram') !!} Instagram
                                </a>
                            </li>
                        @endif
                        @if($tiktokUrl !== '')
                            <li>
                                <a href="{{ safe_url($tiktokUrl) }}" target="_blank" rel="noopener">
                                    {!! icon_svg('tiktok') !!} TikTok
                                </a>
                            </li>
                        @endif
                        @if(setting('email'))
                            <li>
                                <a href="mailto:{{ setting('email') }}">
                                    {!! icon_svg('mail') !!} {{ setting('email') }}
                                </a>
                            </li>
                        @endif
                    @endif
                </ul>
            </div>
        </div>

        <div class="container footer-bottom">
            <span>{{ $copyrightText }}</span>
            @if(setting_on('show_visits', true))
                <span class="footer-visits" title="{{ setting_t('label_footer_visits', 'Kunjungan') }}">
                    {!! icon_svg('activity') !!} {{ setting_t('label_footer_visits', __('Kunjungan')) }}:
                    <strong>{{ number_format($visitTotal, 0, ',', '.') }}</strong>
                </span>
            @endif
            <a href="#beranda">{{ setting_t('label_back_to_top', __('Kembali ke atas')) }} ↑</a>
        </div>
    </footer>

    @if(setting_on('show_whatsapp_float', true))
    <a href="{{ whatsapp_url() }}" class="wa-float" target="_blank" rel="noopener" aria-label="{{ __('Chat via WhatsApp') }}">
        <span class="wa-float-icon">{!! icon_svg('whatsapp') !!}</span>
        <span class="wa-float-text">{{ __('Chat via WhatsApp') }}</span>
    </a>
    @endif

    <button type="button" class="to-top" id="toTop" aria-label="{{ __('Kembali ke atas') }}" hidden>
        {!! icon_svg('arrow-up-right') !!}
    </button>

    <script src="{{ asset('js/site.js') }}?v=11" defer></script>
</body>
</html>
