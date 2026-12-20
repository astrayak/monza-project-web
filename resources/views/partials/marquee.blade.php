@php
    $marqueeItems = collect($marqueeItems ?? [])
        ->map(fn ($item) => trim((string) (is_object($item) ? $item->tr('text') : $item)))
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
