@php
    $marqueeItems = collect(preg_split('/[,\n]+/', (string) setting_t('hero_marquee', '')))
        ->map(fn ($item) => trim($item))
        ->filter()
        ->unique()
        ->values();
@endphp

@if($marqueeItems->isNotEmpty())
    <div class="marquee" aria-hidden="true">
        <div class="marquee-track">
            @for($copy = 0; $copy < 2; $copy++)
                <div class="marquee-group">
                    @foreach($marqueeItems as $item)
                        <span>{{ $item }}</span>
                        {!! icon_svg('bolt') !!}
                    @endforeach
                </div>
            @endfor
        </div>
    </div>
@endif
