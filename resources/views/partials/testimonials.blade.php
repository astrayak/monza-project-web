<section class="section testimonials" id="testimoni" aria-labelledby="testimonials-title">
    <div class="container">
        <div class="section-head">
            <div class="section-head-copy">
                <p class="eyebrow reveal">{{ setting_t('testimonials_badge', '') }}</p>
                <h2 class="section-title reveal" id="testimonials-title" style="--delay: 1">{{ setting_t('testimonials_title', '') }}</h2>
            </div>
            <p class="section-desc reveal" style="--delay: 2">{!! rich_text(setting_t('testimonials_description', '')) !!}</p>
        </div>

        @if($testimonials->isNotEmpty())
            <div class="testimonial-slider reveal" data-testimonial-slider>
                <div class="testimonial-rail" id="testimonialRail" tabindex="0" aria-roledescription="carousel" aria-label="{{ __('Daftar testimoni klien. Geser atau gunakan tombol panah.') }}">
                    @foreach($testimonials as $testimonial)
                        @php
                            $rating = max(1, min(5, (int) $testimonial->rating));
                            $avatar = (string) $testimonial->avatar;
                        @endphp
                        <article class="testimonial-card" role="group" aria-roledescription="slide" aria-label="{{ $loop->iteration }} / {{ $testimonials->count() }}">
                            <div class="testimonial-stars" role="img" aria-label="{{ __('Rating :rating dari 5', ['rating' => $rating]) }}">
                                @for($star = 1; $star <= 5; $star++)
                                    <span class="{{ $star <= $rating ? 'is-on' : 'is-off' }}">{!! icon_svg('star') !!}</span>
                                @endfor
                            </div>
                            <blockquote>“{!! rich_text($testimonial->tr('quote')) !!}”</blockquote>
                            <footer>
                                @if($avatar !== '')
                                    <img src="{{ media_url($avatar) }}" alt="{{ __('Foto :name', ['name' => $testimonial->name]) }}" class="testimonial-avatar testimonial-avatar--photo" loading="lazy" width="46" height="46">
                                @else
                                    <span class="testimonial-avatar" aria-hidden="true">{{ initials($testimonial->name) }}</span>
                                @endif
                                <span class="testimonial-person">
                                    <strong>{{ $testimonial->name }}</strong>
                                    @if($testimonial->tr('role'))
                                        <span>{{ $testimonial->tr('role') }}</span>
                                    @endif
                                </span>
                            </footer>
                            <span class="testimonial-quote-icon" aria-hidden="true">{!! icon_svg('quote') !!}</span>
                        </article>
                    @endforeach
                </div>

                <div class="testimonial-footer">
                    <div class="rail-progress" aria-hidden="true"><span id="railProgress"></span></div>
                    <div class="rail-dots" id="railDots" role="tablist" aria-label="{{ __('Pilih testimoni') }}"></div>
                    <div class="rail-buttons">
                        <button type="button" class="rail-btn" id="railPrev" aria-label="{{ __('Testimoni sebelumnya') }}">{!! icon_svg('chevron-left') !!}</button>
                        <button type="button" class="rail-btn" id="railNext" aria-label="{{ __('Testimoni berikutnya') }}">{!! icon_svg('chevron-right') !!}</button>
                    </div>
                </div>
            </div>
        @else
            <div class="empty-state empty-state--light reveal">
                <span class="empty-icon" aria-hidden="true">{!! icon_svg('message') !!}</span>
                <h3>{{ __('Belum ada testimoni yang ditampilkan.') }}</h3>
                <p>{{ __('Jadilah yang pertama bekerja sama dengan Monza Project.') }}</p>
                <a href="{{ whatsapp_url() }}" class="btn btn-dark" target="_blank" rel="noopener">{{ __('Mulai diskusi') }} {!! icon_svg('arrow-up-right') !!}</a>
            </div>
        @endif
    </div>
</section>
