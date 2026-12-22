@php
    $siteName = setting('site_name', 'Monza Project');
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex, nofollow, noarchive">
    <meta name="theme-color" content="#05052a">
    <title>Masuk Panel Admin — {{ $siteName }}</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}?v=4" sizes="any">
    <link rel="icon" type="image/png" sizes="96x96" href="{{ asset('images/brand/favicon-96.png') }}?v=4">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brand/apple-touch-icon.png') }}?v=4">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Bricolage+Grotesque:opsz,wght@12..96,400..800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}?v=12">
</head>
<body class="login-body">
    <main class="login-shell">
        <section class="login-showcase" aria-hidden="true">
            <div class="login-orb login-orb-a"></div>
            <div class="login-orb login-orb-b"></div>
            <div class="login-grid-lines"></div>

            <div class="login-showcase-top">
                <img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ $siteName }}" width="1600" height="1219">
                <span class="login-badge">{!! icon_svg('shield') !!} Area terbatas</span>
            </div>

            <div class="login-showcase-copy">
                <p class="login-showcase-kicker">// Studio Panel</p>
                <h1>Semua tampilan situs, dalam satu kendali.</h1>
                <p>Kelola layanan, galeri, testimoni, dan konten {{ $siteName }} tanpa menyentuh kode. Perubahan langsung tampil di situs.</p>
            </div>

            <ul class="login-feature-list">
                <li><span class="login-feature-icon">{!! icon_svg('check') !!}</span>Atur teks, warna, dan gambar dari satu halaman</li>
                <li><span class="login-feature-icon">{!! icon_svg('check') !!}</span>Tambah layanan, proyek, dan testimoni kapan saja</li>
                <li><span class="login-feature-icon">{!! icon_svg('check') !!}</span>Halaman ini tidak ditautkan dari situs publik</li>
            </ul>

            <p class="login-showcase-foot">MONZA PROJECT · PRIVATE ACCESS</p>
        </section>

        <section class="login-panel">
            <div class="login-card">
                <a href="{{ route('home') }}" class="login-mobile-brand" aria-label="{{ $siteName }} — kembali ke situs">
                    <img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ $siteName }}" width="1600" height="1219">
                </a>

                <p class="login-kicker">Panel Admin</p>
                <h2>Masuk ke Studio Panel</h2>
                <p class="login-sub">Gunakan akun admin yang diberikan pengelola situs. Tidak ada pendaftaran publik.</p>

                @if(session('status'))
                    <div class="alert alert-success" role="status">
                        <span class="alert-icon">{!! icon_svg('check') !!}</span>
                        <span class="alert-text">{{ session('status') }}</span>
                    </div>
                @endif

                @if($errors->any())
                    <div class="alert alert-error" role="alert">
                        <span class="alert-icon">{!! icon_svg('shield') !!}</span>
                        <div class="alert-text">
                            @foreach($errors->all() as $error)
                                <span>{{ $error }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.login.attempt') }}" class="login-form">
                    @csrf
                    <div class="afield">
                        <label for="email">Email admin</label>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" inputmode="email" placeholder="nama@domain.com" @class(['is-invalid' => $errors->has('email')])>
                    </div>

                    <div class="afield">
                        <label for="password">Password</label>
                        <div class="password-wrap">
                            <input type="password" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan password" @class(['is-invalid' => $errors->has('password')])>
                            <button type="button" class="password-toggle" data-password-toggle data-password-target="password" aria-label="Tampilkan password">
                                {!! icon_svg('eye') !!}
                            </button>
                        </div>
                    </div>

                    <label class="icheck login-remember">
                        <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                        <span>Ingat saya di perangkat ini</span>
                    </label>

                    <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                        Masuk ke Panel {!! icon_svg('arrow-right') !!}
                    </button>
                </form>

                <a href="{{ route('home') }}" class="login-back">
                    {!! icon_svg('chevron-left') !!} Kembali ke situs
                </a>
            </div>

            <p class="login-copyright">© {{ date('Y') }} {{ $siteName }} · Panel internal</p>
        </section>
    </main>

    <script src="{{ asset('js/admin.js') }}?v=16" defer></script>
</body>
</html>
