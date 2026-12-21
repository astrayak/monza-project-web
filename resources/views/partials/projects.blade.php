@php
    $projectCards = $projects->map(function ($project) {
        return [
            'title' => (string) $project->tr('title'),
            'category' => (string) $project->tr('category'),
            'description' => rich_text((string) $project->tr('description')),
            'client' => (string) $project->client,
            'year' => (string) $project->year,
        ];
    });
    $categories = $projectCards->pluck('category')->filter()->unique()->values();
@endphp

<section class="section projects" id="proyek" aria-labelledby="projects-title">
    <div class="container">
        <div class="section-head">
            <div class="section-head-copy">
                <p class="eyebrow reveal">{{ setting_t('projects_badge', '') }}</p>
                <h2 class="section-title reveal" id="projects-title" style="--delay: 1">{{ setting_t('projects_title', '') }}</h2>
            </div>
            <p class="section-desc reveal" style="--delay: 2">{!! rich_text(setting_t('projects_description', '')) !!}</p>
        </div>

        @if($projects->isNotEmpty())
            <div class="filter-bar reveal" role="group" aria-label="{{ __('Filter kategori proyek') }}">
                <button type="button" class="filter-btn is-active" data-filter="all" aria-pressed="true">
                    {{ __('Semua') }} <span>{{ $projects->count() }}</span>
                </button>
                @foreach($categories as $category)
                    <button type="button" class="filter-btn" data-filter="{{ \Illuminate\Support\Str::slug($category) }}" aria-pressed="false">
                        {{ $category }} <span>{{ $projectCards->where('category', $category)->count() }}</span>
                    </button>
                @endforeach
            </div>

            <div class="projects-grid" id="projectsGrid">
                @foreach($projects as $project)
                    @php
                        $card = $projectCards[$loop->index];
                        $projectImage = (string) $project->image;
                        $categorySlug = \Illuminate\Support\Str::slug($card['category']);
                    @endphp
                    <article class="project-card reveal" data-category="{{ $categorySlug }}" style="--delay: {{ $loop->index % 3 }}">
                        <button
                            type="button"
                            class="project-open"
                            aria-label="{{ __('Lihat detail proyek :title', ['title' => $card['title']]) }}"
                            data-title="{{ $card['title'] }}"
                            data-category-label="{{ $card['category'] }}"
                            data-client="{{ $card['client'] }}"
                            data-year="{{ $card['year'] }}"
                            data-description="{{ $card['description'] }}"
                            data-image="{{ $projectImage !== '' ? media_url($projectImage) : '' }}"
                            data-featured="{{ $project->is_featured ? '1' : '0' }}"
                        >
                            <span class="project-media">
                                @if($projectImage !== '')
                                    <img src="{{ media_url($projectImage) }}" alt="{{ __('Proyek :title — :category', ['title' => $card['title'], 'category' => $card['category']]) }}" loading="lazy" width="1184" height="880">
                                @else
                                    <span class="project-placeholder" aria-hidden="true">{!! icon_svg('image') !!}</span>
                                @endif
                                <span class="project-badge">{{ $card['category'] }}</span>
                                @if($project->is_featured)
                                    <span class="project-badge project-badge--accent">{{ __('Unggulan') }}</span>
                                @endif
                            </span>
                            <span class="project-info">
                                <span class="project-meta">
                                    {{ $card['client'] !== '' ? $card['client'] : setting('site_name', 'Monza Project') }}@if($card['year'] !== '') &nbsp;·&nbsp; {{ $card['year'] }}@endif
                                </span>
                                <span class="project-title">{{ $card['title'] }}</span>
                                <span class="project-more">{{ setting_t('label_project_story', __('Lihat cerita')) }} {!! icon_svg('arrow-up-right') !!}</span>
                            </span>
                        </button>
                    </article>
                @endforeach
            </div>

            <p class="projects-empty" id="projectsEmpty" hidden>{{ __('Belum ada proyek di kategori ini. Coba pilih "Semua".') }}</p>
        @else
            <div class="empty-state reveal">
                <span class="empty-icon" aria-hidden="true">{!! icon_svg('image') !!}</span>
                <h3>{{ __('Portofolio segera hadir.') }}</h3>
                <p>{{ __('Kami sedang menyiapkan dokumentasi karya terbaru. Sementara itu, ngobrol dulu yuk lewat WhatsApp.') }}</p>
                <a href="{{ whatsapp_url() }}" class="btn btn-primary" target="_blank" rel="noopener">{{ __('Chat WhatsApp') }} {!! icon_svg('arrow-up-right') !!}</a>
            </div>
        @endif
    </div>
</section>

<div class="lightbox" id="lightbox" hidden role="dialog" aria-modal="true" aria-labelledby="lightboxTitle">
    <div class="lightbox-backdrop" data-lightbox-close></div>
    <div class="lightbox-dialog" role="document">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="{{ __('Tutup detail proyek') }}">
            {!! icon_svg('close') !!}
        </button>
        <div class="lightbox-media">
            <img src="" alt="" id="lightboxImage">
            <span class="lightbox-placeholder" id="lightboxPlaceholder" hidden aria-hidden="true">{!! icon_svg('image') !!}</span>
        </div>
        <div class="lightbox-body">
            <div class="lightbox-tags">
                <span class="lightbox-cat" id="lightboxCategory"></span>
                <span class="lightbox-featured" id="lightboxFeatured" hidden>{{ __('Unggulan') }}</span>
            </div>
            <h3 class="lightbox-title" id="lightboxTitle"></h3>
            <p class="lightbox-desc" id="lightboxDescription"></p>
            <dl class="lightbox-meta">
                <div>
                    <dt>{{ __('Klien') }}</dt>
                    <dd id="lightboxClient">—</dd>
                </div>
                <div>
                    <dt>{{ __('Tahun') }}</dt>
                    <dd id="lightboxYear">—</dd>
                </div>
            </dl>
            <div class="lightbox-nav">
                <button type="button" id="lightboxPrev" aria-label="{{ __('Proyek sebelumnya') }}">{!! icon_svg('chevron-left') !!}</button>
                <button type="button" id="lightboxNext" aria-label="{{ __('Proyek berikutnya') }}">{!! icon_svg('chevron-right') !!}</button>
                <span class="lightbox-count" id="lightboxCount" aria-hidden="true"></span>
            </div>
        </div>
    </div>
</div>
