@extends('layouts.admin')

@php
    $editing = $item->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $item->is_active;
@endphp

@section('title', $editing ? 'Edit Teks Slider' : 'Tambah Teks Slider')
@section('eyebrow', 'Konten Situs · Teks Slider')

@section('actions')
    <a href="{{ route('admin.marquee-items.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.marquee-items.update', $item) : route('admin.marquee-items.store') }}" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Detail teks</h2>
                        <p>Teks ini tampil bergantian di pita slider berwarna aksen.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="text">Teks <span class="req">*</span></label>
                            <input type="text" id="text" name="text" value="{{ old('text', $item->text) }}" required maxlength="120" placeholder="Contoh: Brand Identity" class="@error('text') is-invalid @enderror">
                            @error('text')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="text_en">Teks (English) <span class="opt">opsional</span></label>
                            <input type="text" id="text_en" name="text_en" value="{{ old('text_en', $item->text_en) }}" maxlength="120" placeholder="Contoh: Brand Identity" class="@error('text_en') is-invalid @enderror">
                            @error('text_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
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
                            <p>Atur status dan urutan tampil di slider.</p>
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
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $item->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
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
