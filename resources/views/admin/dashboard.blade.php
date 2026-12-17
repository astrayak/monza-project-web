@extends('layouts.admin')

@section('title', 'Dashboard')
@section('eyebrow', 'Ringkasan')

@section('actions')
    <a href="{{ route('home') }}" target="_blank" rel="noopener" class="abtn abtn-ghost topbar-hide-sm">
        {!! icon_svg('eye') !!} Lihat Situs
    </a>
@endsection

@section('content')
    @php
        $adminName = auth('admin')->user()?->name ?? 'Admin';
    @endphp

    <section class="dash-hero">
        <div class="dash-hero-copy">
            <p class="dash-kicker">// Selamat datang kembali</p>
            <h2>Halo, {{ $adminName }}.</h2>
            <p>Semua yang tampil di situs {{ setting('site_name', 'Monza Project') }} bisa kamu atur dari sini. Pilih menu di samping untuk mulai mengubah konten.</p>
            <div class="dash-hero-actions">
                <a href="{{ route('home') }}" target="_blank" rel="noopener" class="abtn abtn-lime">
                    {!! icon_svg('eye') !!} Lihat Situs
                </a>
                <a href="{{ route('admin.projects.create') }}" class="abtn abtn-outline-light">
                    {!! icon_svg('plus') !!} Tambah Proyek
                </a>
            </div>
        </div>
        <div class="dash-hero-side">
            <span class="dash-date">{{ now()->locale('id')->translatedFormat('l, j F Y') }}</span>
            <div class="dash-logo-tile">
                <img src="{{ asset('images/brand/logo-light.png') }}" alt="{{ setting('site_name', 'Monza Project') }}" width="1600" height="1219">
            </div>
        </div>
    </section>

    <section class="acard visits-card" aria-labelledby="visits-title">
        <div class="acard-head">
            <div>
                <h2 id="visits-title">{{ __('Kunjungan') }}</h2>
                <p>{{ __('Jumlah kunjungan halaman situs publik.') }}</p>
            </div>
            <span class="visits-card-icon">{!! icon_svg('activity') !!}</span>
        </div>
        <div class="acard-body">
            <div class="visits-grid">
                <div class="visit-item">
                    <span>{{ __('Hari ini') }}</span>
                    <strong>{{ number_format($visitStats['today'], 0, ',', '.') }}</strong>
                </div>
                <div class="visit-item">
                    <span>{{ __('Minggu ini') }}</span>
                    <strong>{{ number_format($visitStats['week'], 0, ',', '.') }}</strong>
                </div>
                <div class="visit-item">
                    <span>{{ __('Bulan ini') }}</span>
                    <strong>{{ number_format($visitStats['month'], 0, ',', '.') }}</strong>
                </div>
                <div class="visit-item visit-item--total">
                    <span>{{ __('Total') }}</span>
                    <strong>{{ number_format($visitStats['total'], 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </section>

    @if($whatsappIsExample)
        <div class="notice notice--warn">
            <span class="notice-icon">{!! icon_svg('message') !!}</span>
            <div class="notice-text">
                <strong>Konten awal masih berupa contoh.</strong>
                <span>Nomor WhatsApp, tautan Instagram/TikTok, statistik, dan portofolio di situs masih data contoh. Ganti dengan data asli Monza Project sebelum situs dibagikan ke publik.</span>
            </div>
            <a href="{{ route('admin.settings.edit') }}" class="abtn abtn-ghost abtn-sm">Ganti sekarang</a>
        </div>
    @endif

    <div class="dash-stats">
        <a href="{{ route('admin.services.index') }}" class="dash-stat">
            <span class="dash-stat-top">
                <span class="dash-stat-icon tone-lime">{!! icon_svg('sparkles') !!}</span>
                {!! icon_svg('arrow-up-right', 'dash-stat-arrow') !!}
            </span>
            <strong>{{ $counts['services'] }}</strong>
            <span class="dash-stat-label">Layanan</span>
            <span class="dash-stat-sub">Kartu layanan aktif &amp; nonaktif</span>
        </a>
        <a href="{{ route('admin.projects.index') }}" class="dash-stat">
            <span class="dash-stat-top">
                <span class="dash-stat-icon tone-blue">{!! icon_svg('image') !!}</span>
                {!! icon_svg('arrow-up-right', 'dash-stat-arrow') !!}
            </span>
            <strong>{{ $counts['projects'] }}</strong>
            <span class="dash-stat-label">Proyek &amp; Galeri</span>
            <span class="dash-stat-sub">Foto karya yang tampil di situs</span>
        </a>
        <a href="{{ route('admin.testimonials.index') }}" class="dash-stat">
            <span class="dash-stat-top">
                <span class="dash-stat-icon tone-pink">{!! icon_svg('message') !!}</span>
                {!! icon_svg('arrow-up-right', 'dash-stat-arrow') !!}
            </span>
            <strong>{{ $counts['testimonials'] }}</strong>
            <span class="dash-stat-label">Testimoni</span>
            <span class="dash-stat-sub">Cerita dari klien</span>
        </a>
        <a href="{{ route('admin.steps.index') }}" class="dash-stat">
            <span class="dash-stat-top">
                <span class="dash-stat-icon tone-amber">{!! icon_svg('layout') !!}</span>
                {!! icon_svg('arrow-up-right', 'dash-stat-arrow') !!}
            </span>
            <strong>{{ $counts['steps'] }}</strong>
            <span class="dash-stat-label">Langkah Kerja</span>
            <span class="dash-stat-sub">Alur proses di bagian cara kerja</span>
        </a>
        <a href="{{ route('admin.stats.index') }}" class="dash-stat">
            <span class="dash-stat-top">
                <span class="dash-stat-icon tone-navy">{!! icon_svg('bolt') !!}</span>
                {!! icon_svg('arrow-up-right', 'dash-stat-arrow') !!}
            </span>
            <strong>{{ $counts['stats'] }}</strong>
            <span class="dash-stat-label">Statistik</span>
            <span class="dash-stat-sub">Angka pencapaian di bagian tentang</span>
        </a>
    </div>

    <section class="acard activity-log-wrap">
        <div class="acard-head">
            <div>
                <h2>{{ __('Log Aktivitas') }}</h2>
                <p>{{ __('10 aktivitas terakhir') }} — {{ __('Kapan login, logout, atau sesi berakhir karena tidak aktif.') }}</p>
            </div>
            <a href="{{ route('admin.activity-log.index') }}" class="alink">{{ __('Semua') }} {!! icon_svg('arrow-right') !!}</a>
        </div>
        <div class="acard-body acard-body--flush">
            @if($activityLogs->isEmpty())
                <div class="dash-empty">
                    <span class="dash-empty-icon">{!! icon_svg('activity') !!}</span>
                    <p>{{ __('Belum ada aktivitas tercatat.') }}</p>
                </div>
            @else
                <div class="activity-grid">
                    @foreach($activityLogs as $log)
                        <article class="activity-log-card activity-log-card--{{ $log->action }}">
                            <span class="activity-log-icon">{!! icon_svg($log->actionIcon()) !!}</span>
                            <div class="activity-log-body">
                                <strong>{{ $log->actionLabel() }}</strong>
                                <span class="activity-log-who">{{ $log->admin_name ?: $log->admin_email }}</span>
                                <time datetime="{{ $log->created_at?->toIso8601String() }}">{{ $log->created_at?->locale(app()->getLocale())->translatedFormat('d M Y · H:i') }}</time>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    <div class="dash-grid">
        <section class="acard">
            <div class="acard-head">
                <div>
                    <h2>Proyek terbaru</h2>
                    <p>Galeri yang tampil di bagian “Karya terpilih”.</p>
                </div>
                <a href="{{ route('admin.projects.index') }}" class="alink">Semua proyek {!! icon_svg('arrow-right') !!}</a>
            </div>
            <div class="acard-body acard-body--flush">
                @if($recentProjects->isEmpty())
                    <div class="dash-empty">
                        <span class="dash-empty-icon">{!! icon_svg('image') !!}</span>
                        <p>Belum ada proyek. Tambahkan foto karya pertama kamu.</p>
                        <a href="{{ route('admin.projects.create') }}" class="abtn abtn-primary abtn-sm">{!! icon_svg('plus') !!} Tambah Proyek</a>
                    </div>
                @else
                    <div class="recent-list">
                        @foreach($recentProjects as $project)
                            <a href="{{ route('admin.projects.edit', $project) }}" class="recent-item">
                                <span class="recent-thumb">
                                    @if($project->image)
                                        <img src="{{ media_url($project->image) }}" alt="" loading="lazy">
                                    @else
                                        {!! icon_svg('image') !!}
                                    @endif
                                </span>
                                <span class="recent-info">
                                    <strong>{{ $project->title }}</strong>
                                    <small>{{ $project->category }}@if($project->year) · {{ $project->year }}@endif</small>
                                </span>
                                <span class="pill {{ $project->is_active ? 'pill-on' : 'pill-off' }}">{{ $project->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                <span class="recent-go">{!! icon_svg('edit') !!}</span>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </section>

        <div class="dash-side">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Akses cepat</h2>
                        <p>Tambahkan konten baru dalam sekali klik.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="quick-grid">
                        <a href="{{ route('admin.projects.create') }}" class="quick-item">
                            <span class="quick-icon tone-lime">{!! icon_svg('image') !!}</span>
                            <span><strong>Tambah foto proyek</strong><small>Unggah karya baru ke galeri</small></span>
                        </a>
                        <a href="{{ route('admin.testimonials.create') }}" class="quick-item">
                            <span class="quick-icon tone-pink">{!! icon_svg('message') !!}</span>
                            <span><strong>Tambah testimoni</strong><small>Masukkan cerita klien</small></span>
                        </a>
                        <a href="{{ route('admin.services.create') }}" class="quick-item">
                            <span class="quick-icon tone-blue">{!! icon_svg('sparkles') !!}</span>
                            <span><strong>Tambah layanan</strong><small>Buat kartu layanan baru</small></span>
                        </a>
                        <a href="{{ route('admin.settings.edit') }}" class="quick-item">
                            <span class="quick-icon tone-amber">{!! icon_svg('palette') !!}</span>
                            <span><strong>Atur tampilan</strong><small>Warna, logo, teks, dan kontak</small></span>
                        </a>
                    </div>
                </div>
            </section>

            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Testimoni terbaru</h2>
                        <p>Kutipan klien yang tampil di bagian testimoni.</p>
                    </div>
                    <a href="{{ route('admin.testimonials.index') }}" class="alink">Semua {!! icon_svg('arrow-right') !!}</a>
                </div>
                <div class="acard-body acard-body--flush">
                    @forelse($recentTestimonials as $testimonial)
                        <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="mini-quote">
                            <span class="mini-quote-stars" aria-hidden="true">
                                @for($i = 0; $i < 5; $i++){!! icon_svg('star') !!}@endfor
                            </span>
                            <span class="mini-quote-text">“{{ \Illuminate\Support\Str::limit($testimonial->quote, 96) }}”</span>
                            <span class="mini-quote-name">{{ $testimonial->name }}@if($testimonial->role) · {{ $testimonial->role }}@endif</span>
                        </a>
                    @empty
                        <div class="dash-empty">
                            <span class="dash-empty-icon">{!! icon_svg('message') !!}</span>
                            <p>Belum ada testimoni.</p>
                        </div>
                    @endforelse
                </div>
            </section>
        </div>
    </div>
@endsection
