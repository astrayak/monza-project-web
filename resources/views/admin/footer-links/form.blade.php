@extends('layouts.admin')

@php
    $editing = $link->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $link->is_active;
@endphp

@section('title', $editing ? 'Edit Menu' : 'Tambah Menu')
@section('eyebrow', 'Konten Situs · Menu Footer')

@section('actions')
    <a href="{{ route('admin.footer-links.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.footer-links.update', $link) : route('admin.footer-links.store') }}" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Detail menu</h2>
                        <p>Tautan ini tampil di kolom <strong>Terhubung</strong> pada footer situs.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="label">Label <span class="req">*</span></label>
                            <input type="text" id="label" name="label" value="{{ old('label', $link->label) }}" required maxlength="80" placeholder="Contoh: Instagram" class="@error('label') is-invalid @enderror">
                            @error('label')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="label_en">Label (English) <span class="opt">opsional</span></label>
                            <input type="text" id="label_en" name="label_en" value="{{ old('label_en', $link->label_en) }}" maxlength="80" placeholder="Contoh: Instagram" class="@error('label_en') is-invalid @enderror">
                            @error('label_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield">
                        <label for="url">Tautan / URL <span class="req">*</span></label>
                        <input type="text" id="url" name="url" value="{{ old('url', $link->url) }}" required maxlength="255" placeholder="https://wa.me/6281234567890" class="@error('url') is-invalid @enderror">
                        <p class="ahint">Boleh tautan lengkap (https://...), email (mailto:...), telepon (tel:...), atau tautan dalam situs (#kontak).</p>
                        @error('url')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield afield--narrow">
                        <label for="icon">Ikon</label>
                        <select id="icon" name="icon" class="@error('icon') is-invalid @enderror">
                            @foreach($icons as $value => $iconLabel)
                                <option value="{{ $value }}" @selected(old('icon', $link->icon) === $value)>{{ $iconLabel }}</option>
                            @endforeach
                        </select>
                        @error('icon')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>
                </div>
            </section>
        </div>

        <aside class="form-side">
            <div class="form-side-sticky">
                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Publikasi</h2>
                            <p>Atur status dan urutan tampil di footer.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <label class="atoggle">
                            <input type="checkbox" name="is_active" value="1" @checked($isActive)>
                            <span class="atoggle-track" aria-hidden="true"><span></span></span>
                            <span class="atoggle-text"><strong>Tampilkan di situs</strong><small>Nonaktifkan untuk menyembunyikan sementara.</small></span>
                        </label>
                        <div class="afield afield--compact">
                            <label for="sort_order">Urutan tampil</label>
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $link->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? __('Simpan Perubahan') : __('Simpan') }}
                </button>
            </div>
        </aside>
    </form>
@endsection
