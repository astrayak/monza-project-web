@php
    $currentImage = (string) ($value ?? '');
    $darkPreview = ! empty($dark);
    $removeName = $removeName ?? 'remove_'.$name;
    $inputId = $name.'_input';
    $cropAspect = $aspect ?? 'asli';
@endphp

<div class="image-field" data-image-field data-crop-aspect="{{ $cropAspect }}">
    <div class="image-preview {{ $darkPreview ? 'image-preview--dark' : '' }} {{ $currentImage === '' ? 'image-preview--empty' : '' }}" data-image-preview>
        @if($currentImage !== '')
            <img src="{{ media_url($currentImage) }}" alt="Pratinjau {{ strtolower($label) }}">
        @else
            {!! icon_svg('image') !!}
            <span class="image-preview-empty">Belum ada gambar</span>
        @endif
    </div>

    <label class="image-drop" for="{{ $inputId }}">
        <span class="image-drop-icon" aria-hidden="true">{!! icon_svg('image') !!}</span>
        <span class="image-drop-text">
            <strong>Pilih gambar baru</strong>
            <small>atau seret &amp; lepas file ke sini</small>
        </span>
        <input type="file" id="{{ $inputId }}" name="{{ $name }}" accept="image/jpeg,image/png,image/webp" data-image-input @class(['is-invalid' => $errors->has($name)])>
    </label>

    @if($currentImage !== '')
        <label class="icheck icheck--danger">
            <input type="checkbox" name="{{ $removeName }}" value="1" data-image-remove>
            <span>Hapus gambar saat ini saat menyimpan</span>
        </label>
    @endif

    @if(! empty($hint))
        <p class="ahint">{{ $hint }}</p>
    @endif
    @error($name)
        <p class="afield-error">{{ $message }}</p>
    @enderror
</div>
