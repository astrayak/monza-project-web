@php
    $waDisplay = whatsapp_display();
    $instagramUrl = trim((string) setting('instagram_url', ''));
    $tiktokUrl = trim((string) setting('tiktok_url', ''));
    $instagramHandle = ltrim((string) setting('instagram_handle', ''), '@');
    $tiktokHandle = ltrim((string) setting('tiktok_handle', ''), '@');
    $email = trim((string) setting('email', ''));
    $location = trim((string) setting_t('location', ''));
    $hours = trim((string) setting_t('contact_hours', ''));
@endphp

<section class="section contact" id="kontak" aria-labelledby="contact-title">
    <div class="container">
        <div class="section-head">
            <div class="section-head-copy">
                <p class="eyebrow reveal">{{ setting_t('contact_badge', '') }}</p>
                <h2 class="section-title reveal" id="contact-title" style="--delay: 1">{{ setting_t('contact_title', '') }}</h2>
            </div>
            <p class="section-desc reveal" style="--delay: 2">{!! rich_text(setting_t('contact_description', '')) !!}</p>
        </div>

        <div class="contact-grid">
            <a href="{{ whatsapp_url() }}" class="contact-card contact-card--primary reveal" target="_blank" rel="noopener" style="--delay: 0">
                <span class="contact-icon" aria-hidden="true">{!! icon_svg('whatsapp') !!}</span>
                <span class="contact-label">{{ setting_t('label_contact_wa_label', __('WhatsApp · Balasan tercepat')) }}</span>
                <strong class="contact-value">{{ $waDisplay !== '' ? $waDisplay : __('Chat sekarang') }}</strong>
                <span class="contact-sub">{{ setting_t('label_contact_wa_sub', __('Langsung terhubung ke tim Monza Project. Konsultasi awal gratis.')) }}</span>
                <span class="contact-arrow" aria-hidden="true">{!! icon_svg('arrow-up-right') !!}</span>
            </a>

            @if($instagramUrl !== '')
                <a href="{{ safe_url($instagramUrl) }}" class="contact-card reveal" target="_blank" rel="noopener" style="--delay: 1">
                    <span class="contact-icon" aria-hidden="true">{!! icon_svg('instagram') !!}</span>
                    <span class="contact-label">Instagram</span>
                    <strong class="contact-value">{{ $instagramHandle !== '' ? '@'.$instagramHandle : __('Lihat profil') }}</strong>
                    <span class="contact-sub">{{ setting_t('label_contact_ig_sub', __('Karya terbaru, proses di balik layar, dan kabar seru lainnya.')) }}</span>
                    <span class="contact-arrow" aria-hidden="true">{!! icon_svg('arrow-up-right') !!}</span>
                </a>
            @else
                <a href="{{ whatsapp_url() }}" class="contact-card reveal" target="_blank" rel="noopener" style="--delay: 1">
                    <span class="contact-icon" aria-hidden="true">{!! icon_svg('message') !!}</span>
                    <span class="contact-label">{{ setting_t('label_contact_quick_label', __('Tanya cepat')) }}</span>
                    <strong class="contact-value">{{ setting_t('label_contact_quick_value', __('Chat kami')) }}</strong>
                    <span class="contact-sub">{{ setting_t('label_contact_quick_sub', __('Butuh jawaban cepat? WhatsApp adalah jalur tercepat.')) }}</span>
                    <span class="contact-arrow" aria-hidden="true">{!! icon_svg('arrow-up-right') !!}</span>
                </a>
            @endif

            @if($tiktokUrl !== '')
                <a href="{{ safe_url($tiktokUrl) }}" class="contact-card reveal" target="_blank" rel="noopener" style="--delay: 2">
                    <span class="contact-icon" aria-hidden="true">{!! icon_svg('tiktok') !!}</span>
                    <span class="contact-label">TikTok</span>
                    <strong class="contact-value">{{ $tiktokHandle !== '' ? '@'.$tiktokHandle : __('Tonton video') }}</strong>
                    <span class="contact-sub">{{ setting_t('label_contact_tiktok_sub', __('Konten singkat, behind the scenes, dan ide-ide cepat.')) }}</span>
                    <span class="contact-arrow" aria-hidden="true">{!! icon_svg('arrow-up-right') !!}</span>
                </a>
            @else
                <a href="{{ whatsapp_url() }}" class="contact-card reveal" target="_blank" rel="noopener" style="--delay: 2">
                    <span class="contact-icon" aria-hidden="true">{!! icon_svg('bolt') !!}</span>
                    <span class="contact-label">{{ setting_t('label_contact_start_label', __('Mulai proyek')) }}</span>
                    <strong class="contact-value">{{ setting_t('label_contact_start_value', __('Diskusi dulu')) }}</strong>
                    <span class="contact-sub">{{ setting_t('label_contact_start_sub', __('Ceritakan idemu. Kami bantu lihat langkah paling masuk akal.')) }}</span>
                    <span class="contact-arrow" aria-hidden="true">{!! icon_svg('arrow-up-right') !!}</span>
                </a>
            @endif
        </div>

        @if($email !== '' || $location !== '' || $hours !== '')
            <div class="contact-info reveal">
                @if($email !== '')
                    <a href="mailto:{{ $email }}" class="contact-info-item">
                        {!! icon_svg('mail') !!}<span>{{ $email }}</span>
                    </a>
                @endif
                @if($location !== '')
                    <span class="contact-info-item">
                        {!! icon_svg('pin') !!}<span>{{ $location }}</span>
                    </span>
                @endif
                @if($hours !== '')
                    <span class="contact-info-item">
                        {!! icon_svg('clock') !!}<span>{{ $hours }}</span>
                    </span>
                @endif
            </div>
        @endif
    </div>
</section>
