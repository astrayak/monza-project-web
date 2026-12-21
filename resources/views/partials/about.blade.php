@php
    $aboutImage = (string) setting('about_image', 'images/demo/about.jpg');
    $aboutParagraphs = collect(preg_split('/\R{2,}/', trim((string) setting_t('about_description', ''))))->filter()->values();
    $aboutPoints = collect(preg_split('/\R+/', (string) setting_t('about_points', '')))->map(fn ($line) => trim($line))->filter()->values();
    $featuredStat = $stats->first();
@endphp

<section class="section about" id="tentang" aria-labelledby="about-title">
    <div class="container">
        <div class="about-grid">
            <div class="about-visual reveal">
                <span class="about-frame" aria-hidden="true"></span>
                <div class="about-media">
                    @if($aboutImage !== '')
                        <img src="{{ media_url($aboutImage) }}" alt="{{ __('Tim :name sedang mengerjakan proyek kreatif', ['name' => setting('site_name', 'Monza Project')]) }}" loading="lazy" width="880" height="1184">
                    @else
                        <span class="about-media-placeholder">{!! icon_svg('sparkles') !!}</span>
                    @endif
                </div>
                @if($featuredStat)
                    <div class="about-card">
                        <span class="about-card-icon" aria-hidden="true">{!! icon_svg('bolt') !!}</span>
                        <span>
                            <strong>{{ $featuredStat->value }}</strong>
                            <small>{{ $featuredStat->tr('label') }}</small>
                        </span>
                    </div>
                @endif
            </div>

            <div class="about-content">
                <p class="eyebrow reveal">{{ setting_t('about_badge', '') }}</p>
                <h2 class="about-title reveal" id="about-title" style="--delay: 1">{{ setting_t('about_title', '') }}</h2>

                <div class="about-text reveal" style="--delay: 2">
                    @foreach($aboutParagraphs as $paragraph)
                        <p>{!! rich_text($paragraph) !!}</p>
                    @endforeach
                </div>

                @if($aboutPoints->isNotEmpty())
                    <ul class="about-points reveal" style="--delay: 3">
                        @foreach($aboutPoints as $point)
                            <li>
                                <span class="point-check" aria-hidden="true">{!! icon_svg('check') !!}</span>
                                <span>{!! rich_text($point) !!}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif

                <a href="#cara-kerja" class="about-link reveal" style="--delay: 4">
                    {{ setting_t('label_about_link', __('Lihat cara kami bekerja')) }} {!! icon_svg('arrow-right') !!}
                </a>
            </div>
        </div>

        @if($stats->isNotEmpty())
            <div class="stats" aria-label="{{ __('Statistik :name', ['name' => setting('site_name', 'Monza Project')]) }}">
                @foreach($stats as $stat)
                    <div class="stat reveal" style="--delay: {{ $loop->index }}">
                        <span class="stat-value" data-count="{{ $stat->value }}">{{ $stat->value }}</span>
                        <span class="stat-label">{{ $stat->tr('label') }}</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
