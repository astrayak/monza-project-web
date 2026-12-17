@extends('layouts.admin')

@section('title', 'Tampilan & Konten')
@section('eyebrow', 'Pengaturan Situs')

@section('actions')
    <button type="submit" form="settingsForm" class="abtn abtn-primary">
        {!! icon_svg('check') !!} Simpan Perubahan
    </button>
@endsection

@section('content')
    @php
        $errorKeys = $errors->keys();
        $firstErrorGroup = null;
        foreach ($groups as $groupKey => $group) {
            foreach ($group['fields'] as $fieldKey => $field) {
                if (in_array($fieldKey, $errorKeys, true)) {
                    $firstErrorGroup = $groupKey;
                    break 2;
                }
            }
        }
        $initialTab = old('_active_tab', $firstErrorGroup ?? array_key_first($groups));
        if (! array_key_exists($initialTab, $groups)) {
            $initialTab = array_key_first($groups);
        }
    @endphp

    <div class="page-intro">
        <p>Ubah teks, warna, logo, dan tautan kontak di sini. Setelah disimpan, perubahan langsung tampil di situs publik. Konten awal masih berupa contoh — ganti dengan data asli Monza Project.</p>
    </div>

    <div class="tabs" data-tabs data-initial-tab="{{ $initialTab }}">
        <div class="tabs-bar" role="tablist" aria-label="Kelompok pengaturan">
            @foreach($groups as $groupKey => $group)
                <button type="button" class="tab-btn {{ $groupKey === $initialTab ? 'is-active' : '' }}" role="tab" id="tab-{{ $groupKey }}" aria-controls="panel-{{ $groupKey }}" aria-selected="{{ $groupKey === $initialTab ? 'true' : 'false' }}" data-tab-target="{{ $groupKey }}">
                    {{ $group['label'] }}
                </button>
            @endforeach
        </div>

        <form method="POST" action="{{ route('admin.settings.update') }}" id="settingsForm" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')
            <input type="hidden" name="_active_tab" value="{{ $initialTab }}" data-tab-input>

            @foreach($groups as $groupKey => $group)
                <section class="acard tab-panel {{ $groupKey === $initialTab ? 'is-active' : '' }}" id="panel-{{ $groupKey }}" role="tabpanel" aria-labelledby="tab-{{ $groupKey }}" data-tab-panel="{{ $groupKey }}" @if($groupKey !== $initialTab) hidden @endif>
                    <div class="acard-head">
                        <div>
                            <h2>{{ $group['label'] }}</h2>
                            <p>{{ $group['description'] ?? '' }}</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <div class="settings-grid">
                            @foreach($group['fields'] as $key => $field)
                                @php
                                    $type = $field['type'] ?? 'text';
                                    $wide = in_array($type, ['textarea', 'image', 'toggle'], true);
                                    $currentValue = old($key, setting($key, $field['default'] ?? ''));
                                    $inputClass = $errors->has($key) ? 'is-invalid' : '';
                                @endphp
                                <div class="afield {{ $wide ? 'afield--wide' : '' }}">
                                    @if($type !== 'image' && $type !== 'toggle')
                                        <label for="field-{{ $key }}">{{ $field['label'] }} @if(($field['required'] ?? false) || $type === 'color')<span class="req" aria-hidden="true">*</span>@endif</label>
                                    @endif

                                    @switch($type)
                                        @case('toggle')
                                            @php $isOn = filter_var($currentValue, FILTER_VALIDATE_BOOLEAN); @endphp
                                            <input type="hidden" name="{{ $key }}" value="0">
                                            <label class="atoggle atoggle--inline" for="field-{{ $key }}">
                                                <input type="checkbox" id="field-{{ $key }}" name="{{ $key }}" value="1" @checked($isOn)>
                                                <span class="atoggle-track" aria-hidden="true"><span></span></span>
                                                <span class="atoggle-text"><strong>{{ $field['label'] }}</strong><small>{{ $isOn ? 'Tampil di situs' : 'Disembunyikan dari situs' }}</small></span>
                                            </label>
                                            @break
                                        @case('textarea')
                                            <textarea id="field-{{ $key }}" name="{{ $key }}" rows="{{ $field['rows'] ?? 3 }}" maxlength="{{ $field['max'] ?? 5000 }}" class="{{ $inputClass }}">{{ $currentValue }}</textarea>
                                            @break

                                        @case('color')
                                            <div class="color-field">
                                                <input type="color" id="field-{{ $key }}" name="{{ $key }}" value="{{ preg_match('/^#[0-9a-fA-F]{6}$/', (string) $currentValue) ? $currentValue : ($field['default'] ?? '#c8f31d') }}" data-color-input class="{{ $inputClass }}">
                                                <code data-color-value>{{ strtoupper((string) $currentValue) }}</code>
                                            </div>
                                            @break

                                        @case('image')
                                            @include('admin.partials.image-field', [
                                                'name' => $key,
                                                'label' => $field['label'],
                                                'value' => setting($key, $field['default'] ?? ''),
                                                'hint' => $field['hint'] ?? '',
                                                'removeName' => 'remove_'.$key,
                                                'dark' => in_array($key, ['logo'], true),
                                            ])
                                            @break

                                        @case('url')
                                            <input type="url" id="field-{{ $key }}" name="{{ $key }}" value="{{ $currentValue }}" maxlength="{{ $field['max'] ?? 255 }}" placeholder="https://..." class="{{ $inputClass }}">
                                            @break

                                        @case('email')
                                            <input type="email" id="field-{{ $key }}" name="{{ $key }}" value="{{ $currentValue }}" maxlength="{{ $field['max'] ?? 120 }}" placeholder="nama@domain.com" class="{{ $inputClass }}">
                                            @break

                                        @default
                                            <input type="text" id="field-{{ $key }}" name="{{ $key }}" value="{{ $currentValue }}" maxlength="{{ $field['max'] ?? 255 }}" class="{{ $inputClass }}">
                                    @endswitch

                                    @if(! in_array($type, ['image', 'toggle'], true) && ! empty($field['hint']))
                                        <p class="ahint">{{ $field['hint'] }}</p>
                                    @endif
                                    @if($type === 'toggle' && ! empty($field['hint']))
                                        <p class="ahint">{{ $field['hint'] }}</p>
                                    @endif
                                    @if($type !== 'image' && $type !== 'toggle')
                                        @error($key)
                                            <p class="afield-error">{{ $message }}</p>
                                        @enderror
                                    @endif
                                </div>

                                @if(in_array($type, ['text', 'textarea'], true))
                                    @php
                                        $enValue = old($key.'_en', setting($key.'_en', config('site_en.'.$key, '')));
                                    @endphp
                                    <div class="afield afield--wide afield--en">
                                        <label for="field-{{ $key }}_en">{{ $field['label'] }} <span class="en-tag">EN</span></label>
                                        @if($type === 'textarea')
                                            <textarea id="field-{{ $key }}_en" name="{{ $key }}_en" rows="{{ $field['rows'] ?? 3 }}" maxlength="{{ $field['max'] ?? 5000 }}" class="{{ $errors->has($key.'_en') ? 'is-invalid' : '' }}">{{ $enValue }}</textarea>
                                        @else
                                            <input type="text" id="field-{{ $key }}_en" name="{{ $key }}_en" value="{{ $enValue }}" maxlength="{{ $field['max'] ?? 255 }}" class="{{ $errors->has($key.'_en') ? 'is-invalid' : '' }}">
                                        @endif
                                        <p class="ahint">English version — leave as is to keep the default translation.</p>
                                        @error($key.'_en')
                                            <p class="afield-error">{{ $message }}</p>
                                        @enderror
                                    </div>
                                @endif
                            @endforeach
                        </div>
                    </div>
                </section>
            @endforeach

            <div class="settings-save">
                <span class="settings-save-note">{!! icon_svg('shield') !!} Perubahan hanya tersimpan setelah kamu menekan tombol simpan.</span>
                <button type="submit" class="abtn abtn-primary abtn-lg">{!! icon_svg('check') !!} Simpan Perubahan</button>
            </div>
        </form>
    </div>
@endsection
