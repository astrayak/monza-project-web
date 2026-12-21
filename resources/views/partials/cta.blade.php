<section class="cta" aria-labelledby="cta-title">
    <span class="cta-bolt" aria-hidden="true">{!! icon_svg('bolt') !!}</span>
    <div class="container cta-inner">
        <div class="cta-copy">
            <p class="cta-kicker reveal">{{ setting_t('contact_badge', '') }} · {{ setting_t('label_cta_kicker', __('Mulai sekarang')) }}</p>
            <h2 class="reveal" id="cta-title" style="--delay: 1">{{ setting_t('cta_title', '') }}</h2>
            <p class="reveal" style="--delay: 2">{!! rich_text(setting_t('cta_description', '')) !!}</p>
        </div>
        <a href="{{ whatsapp_url() }}" class="btn btn-dark btn-lg reveal" target="_blank" rel="noopener" style="--delay: 2">
            {!! icon_svg('whatsapp') !!} {{ setting_t('cta_button_label', '') }}
        </a>
    </div>
</section>
