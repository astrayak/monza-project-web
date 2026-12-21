<section class="section services" id="layanan" aria-labelledby="services-title">
    <div class="container">
        <div class="section-head">
            <div class="section-head-copy">
                <p class="eyebrow reveal">{{ setting_t('services_badge', '') }}</p>
                <h2 class="section-title reveal" id="services-title" style="--delay: 1">{{ setting_t('services_title', '') }}</h2>
            </div>
            <p class="section-desc reveal" style="--delay: 2">{!! rich_text(setting_t('services_description', '')) !!}</p>
        </div>

        @if($services->isNotEmpty())
            <div class="services-grid">
                @foreach($services as $service)
                    @php
                        $serviceTitle = $service->tr('title');
                        $serviceExcerpt = $service->tr('excerpt');
                        $serviceDescription = $service->tr('description');
                        $serviceFeatures = $service->tr('features') ?? [];
                        $servicePrice = trim((string) $service->tr('price_label'));
                        $priceOriginal = trim((string) $service->price_original);
                        $priceDiscount = trim((string) $service->price_discount);
                        $discountLabel = $service->discountText();
                        $promoText = trim((string) $service->tr('promo_text'));

                        if ($priceDiscount === '' && $priceOriginal !== '' && (float) ($service->discount_percent ?? 0) > 0) {
                            $parsed = \App\Models\Service::parseMoney($priceOriginal);
                            if ($parsed !== null) {
                                $priceDiscount = \App\Models\Service::formatRupiah($parsed * (1 - (float) $service->discount_percent / 100));
                            }
                        }

                        $hasDiscount = $priceDiscount !== '';
                        $mainPrice = \App\Models\Service::formatPriceText($hasDiscount ? $priceDiscount : ($servicePrice !== '' ? $servicePrice : $priceOriginal));
                        $strikeRaw = $hasDiscount ? \App\Models\Service::formatPriceText($priceOriginal) : '';
                        $strikePrice = ($strikeRaw !== '' && $strikeRaw !== $mainPrice) ? $strikeRaw : '';
                        $demoMedia = collect();
                        if ((string) $service->image !== '') {
                            $demoMedia->push(['type' => 'image', 'src' => media_url($service->image), 'caption' => '']);
                        }
                        foreach ($service->media ?? [] as $mediaItem) {
                            $demo = $mediaItem->toDemoArray();
                            if ($demo['src'] !== '') {
                                $demoMedia->push($demo);
                            }
                        }
                        $demoPayload = [
                            'title' => (string) $serviceTitle,
                            'description' => rich_text((string) ($serviceDescription ?: $serviceExcerpt)),
                            'badge' => (string) setting_t('label_demo_badge', __('Contoh Layanan')),
                            'cta' => whatsapp_service_url((string) $serviceTitle),
                            'ctaLabel' => (string) setting_t('label_demo_whatsapp', __('Tanya layanan ini via WhatsApp')),
                            'empty' => (string) setting_t('label_demo_empty', __('Contoh untuk layanan ini segera hadir. Chat kami untuk melihat portofolio lengkapnya.')),
                            'media' => $demoMedia->values()->all(),
                        ];
                    @endphp
                    <article class="service-card reveal" style="--delay: {{ $loop->index % 3 }}">
                        <div class="service-card-top">
                            <span class="service-icon" aria-hidden="true">{!! icon_svg($service->icon) !!}</span>
                            <span class="service-num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                        </div>

                        @if($service->image)
                            <div class="service-media">
                                <img src="{{ media_url($service->image) }}" alt="{{ $serviceTitle }}" loading="lazy" decoding="async" width="640" height="360">
                            </div>
                        @endif

                        <h3>{{ $serviceTitle }}</h3>

                        @if($promoText !== '')
                            <div class="service-promo">{!! icon_svg('bolt') !!}<span>{{ $promoText }}</span></div>
                        @endif

                        @if($mainPrice !== '' || $discountLabel !== '')
                            <div class="service-price-block">
                                @if($mainPrice !== '')
                                    <span class="service-price {{ $hasDiscount ? 'service-price--sale' : '' }}">{{ $mainPrice }}</span>
                                @endif
                                @if($strikePrice !== '')
                                    <s class="service-price-old">{{ $strikePrice }}</s>
                                @endif
                                @if($discountLabel !== '')
                                    <span class="service-discount">{{ $discountLabel }}</span>
                                @endif
                            </div>
                        @endif

                        @if($serviceExcerpt)
                            <p class="service-excerpt">{!! rich_text($serviceExcerpt) !!}</p>
                        @endif

                        @if($serviceDescription)
                            <p class="service-desc">{!! rich_text($serviceDescription) !!}</p>
                        @endif

                        @if(! empty($serviceFeatures))
                            <ul class="service-features">
                                @foreach($serviceFeatures as $feature)
                                    <li>{!! icon_svg('check') !!}<span>{{ $feature }}</span></li>
                                @endforeach
                            </ul>
                        @endif

                        <div class="service-actions">
                            <button type="button" class="service-demo-btn" data-service-demo="{{ json_encode($demoPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP) }}">
                                {!! icon_svg('play') !!} {{ setting_t('label_service_demo', __('Lihat contoh')) }}
                                @if($demoMedia->isNotEmpty())
                                    <span class="service-demo-count">{{ $demoMedia->count() }}</span>
                                @endif
                            </button>
                            <a href="{{ whatsapp_service_url($serviceTitle) }}" class="service-link" target="_blank" rel="noopener">
                                {{ setting_t('label_service_cta', __('Diskusikan layanan ini')) }} {!! icon_svg('arrow-up-right') !!}
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-state reveal">
                <span class="empty-icon" aria-hidden="true">{!! icon_svg('sparkles') !!}</span>
                <h3>{{ __('Layanan sedang disiapkan.') }}</h3>
                <p>{{ __('Hubungi kami lewat WhatsApp untuk tahu apa yang bisa kami bantu.') }}</p>
                <a href="{{ whatsapp_url() }}" class="btn btn-primary" target="_blank" rel="noopener">{{ __('Chat WhatsApp') }} {!! icon_svg('arrow-up-right') !!}</a>
            </div>
        @endif
    </div>

    <div class="demo-modal" id="serviceDemo" hidden role="dialog" aria-modal="true" aria-labelledby="serviceDemoTitle">
        <div class="demo-modal-backdrop" data-demo-close></div>
        <div class="demo-modal-dialog" role="document">
            <button type="button" class="demo-modal-close" data-demo-close aria-label="{{ __('Tutup contoh layanan') }}">
                {!! icon_svg('close') !!}
            </button>

            <div class="demo-modal-copy">
                <span class="demo-modal-badge" id="serviceDemoBadge">{{ setting_t('label_demo_badge', __('Contoh Layanan')) }}</span>
                <h3 id="serviceDemoTitle"></h3>
                <p id="serviceDemoDesc"></p>
                <a href="#" class="btn btn-primary demo-modal-cta" id="serviceDemoCta" target="_blank" rel="noopener">
                    {!! icon_svg('whatsapp') !!} <span id="serviceDemoCtaLabel">{{ setting_t('label_demo_whatsapp', __('Tanya layanan ini via WhatsApp')) }}</span>
                </a>
            </div>

            <div class="demo-modal-gallery">
                <div class="demo-stage" id="serviceDemoStage"></div>
                <div class="demo-gallery-foot">
                    <button type="button" class="demo-nav" id="serviceDemoPrev" aria-label="{{ __('Sebelumnya') }}">{!! icon_svg('chevron-left') !!}</button>
                    <div class="demo-thumbs" id="serviceDemoThumbs"></div>
                    <button type="button" class="demo-nav" id="serviceDemoNext" aria-label="{{ __('Berikutnya') }}">{!! icon_svg('chevron-right') !!}</button>
                </div>
                <p class="demo-caption" id="serviceDemoCaption"></p>
            </div>
        </div>
    </div>
</section>
