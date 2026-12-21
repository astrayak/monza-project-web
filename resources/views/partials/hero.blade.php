@php
    $primaryUrl = trim((string) setting('hero_primary_url', ''));
    $primaryHref = $primaryUrl !== '' ? safe_url($primaryUrl, whatsapp_url()) : whatsapp_url();
    $primaryExternal = str_starts_with($primaryHref, 'http');
    $secondaryHref = safe_url(setting('hero_secondary_url', '#proyek'), '#proyek');
    $secondaryExternal = str_starts_with($secondaryHref, 'http');
@endphp

<section class="hero" id="beranda" aria-labelledby="hero-title">
    <div class="hero-bg" aria-hidden="true">
        <span class="orb orb-1"></span>
        <span class="orb orb-2"></span>
        <span class="hero-grid-lines"></span>
    </div>

    <div class="container hero-grid">
        <div class="hero-copy">
            <p class="eyebrow reveal" style="--delay: 0">
                <span class="pulse-dot"></span>{{ setting_t('hero_badge', 'Creative experience studio') }}
            </p>

            <h1 class="hero-title reveal" id="hero-title" style="--delay: 1">
                <span class="line">{{ setting_t('hero_title_1', '') }}</span>
                <span class="line line-accent">{{ setting_t('hero_title_2', '') }}</span>
                <span class="line">{{ setting_t('hero_title_3', '') }}</span>
            </h1>

            <p class="hero-desc reveal" style="--delay: 2">
                {!! rich_text(setting_t('hero_description', '')) !!}
            </p>

            <div class="hero-actions reveal" style="--delay: 3">
                <a href="{{ $primaryHref }}" class="btn btn-primary btn-lg" @if($primaryExternal) target="_blank" rel="noopener" @endif>
                    {{ setting_t('hero_primary_label', '') }} {!! icon_svg('arrow-up-right') !!}
                </a>
                <a href="{{ $secondaryHref }}" class="btn btn-ghost btn-lg" @if($secondaryExternal) target="_blank" rel="noopener" @endif>
                    {{ setting_t('hero_secondary_label', '') }} {!! icon_svg('arrow-right') !!}
                </a>
            </div>

            <p class="hero-note reveal" style="--delay: 4">
                {!! icon_svg('check') !!}
                <span>{{ setting_t('hero_note', '') }}</span>
            </p>
        </div>

        <div class="hero-visual reveal" style="--delay: 2">
            <div class="hero-sticker" aria-hidden="true">
                <svg viewBox="0 0 120 120" class="sticker-ring">
                    <defs>
                        <path id="stickerCircle" d="M60,60 m-43,0 a43,43 0 1,1 86,0 a43,43 0 1,1 -86,0"></path>
                    </defs>
                    <text>
                        <textPath href="#stickerCircle" startOffset="0">{{ __('MONZA PROJECT • IDE JADI NYATA • ') }}</textPath>
                    </text>
                </svg>
                <span class="sticker-bolt">{!! icon_svg('bolt') !!}</span>
            </div>

            <div class="float-chip chip-a" aria-hidden="true">
                {!! icon_svg('smartphone') !!}
                <span><strong>{{ setting_t('label_chip_a_title', __('Tanpa aplikasi')) }}</strong><small>{{ setting_t('label_chip_a_text', __('Langsung dari browser')) }}</small></span>
            </div>

            <div class="float-chip chip-b" aria-hidden="true">
                <span class="chip-glyph">LIVE</span>
                <span><strong>{{ setting_t('label_chip_b_title', __('Reaktif')) }}</strong><small>{{ setting_t('label_chip_b_text', __('Ikut gerak kamu')) }}</small></span>
            </div>

            <div class="lightlab" id="lightLab">
                <div class="lightlab-top">
                    <div class="lightlab-title">
                        <span class="live-dot" aria-hidden="true"></span>
                        <span>{{ setting_t('hero_panel_title', 'Monza Light Lab') }}</span>
                    </div>
                    <span class="lightlab-tag">LIVE</span>
                </div>

                <div class="lightlab-stage" id="lightStage">
                    <canvas id="lightCanvas" role="img" aria-label="{{ __('Panel cahaya interaktif. Gerakkan kursor atau ketuk untuk mengubah pola cahaya.') }}"></canvas>
                    <div class="lightlab-hint">
                        <span class="hint-dot" aria-hidden="true"></span>
                        <span>{{ setting_t('hero_panel_hint', '') }}</span>
                    </div>
                </div>

                <div class="lightlab-controls" role="group" aria-label="{{ __('Pilih pola cahaya') }}">
                    <button type="button" class="lab-btn is-active" data-mode="wave" aria-pressed="true">{{ setting_t('label_lab_wave', __('Gelombang')) }}</button>
                    <button type="button" class="lab-btn" data-mode="pulse" aria-pressed="false">{{ setting_t('label_lab_pulse', __('Denyut')) }}</button>
                    <button type="button" class="lab-btn" data-mode="sparkle" aria-pressed="false">{{ setting_t('label_lab_sparkle', __('Acak')) }}</button>
                    <button type="button" class="lab-btn" data-mode="off" aria-pressed="false">{{ setting_t('label_lab_off', __('Mati')) }}</button>
                    <span class="lab-readout" id="labReadout" aria-hidden="true">WAVE · LIVE</span>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-cue" aria-hidden="true">
        <span></span> {{ setting_t('label_scroll_cue', __('Scroll untuk jelajah')) }}
    </div>
</section>
