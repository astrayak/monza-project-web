<section class="section process" id="cara-kerja" aria-labelledby="process-title">
    <div class="container">
        <div class="section-head">
            <div class="section-head-copy">
                <p class="eyebrow reveal">{{ setting_t('process_badge', '') }}</p>
                <h2 class="section-title reveal" id="process-title" style="--delay: 1">{{ setting_t('process_title', '') }}</h2>
            </div>
            <p class="section-desc reveal" style="--delay: 2">{!! rich_text(setting_t('process_description', '')) !!}</p>
        </div>

        @if($steps->isNotEmpty())
            <ol class="process-list">
                @foreach($steps as $step)
                    <li class="process-step reveal" style="--delay: {{ $loop->index % 4 }}">
                        <span class="process-dot" aria-hidden="true"></span>
                        <span class="process-num" aria-hidden="true">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        <h3>{{ $step->tr('title') }}</h3>
                        @if($step->tr('description'))
                            <p>{!! rich_text($step->tr('description')) !!}</p>
                        @endif
                    </li>
                @endforeach
            </ol>
        @else
            <div class="empty-state reveal">
                <span class="empty-icon" aria-hidden="true">{!! icon_svg('sparkles') !!}</span>
                <h3>{{ __('Alur kerja akan segera ditampilkan.') }}</h3>
                <p>{{ __('Hubungi kami lewat WhatsApp untuk mengetahui cara kami bekerja.') }}</p>
                <a href="{{ whatsapp_url() }}" class="btn btn-primary" target="_blank" rel="noopener">{{ __('Chat WhatsApp') }} {!! icon_svg('arrow-up-right') !!}</a>
            </div>
        @endif
    </div>
</section>
