@extends('layouts.admin')

@php
    $editing = $step->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $step->is_active;
@endphp

@section('title', $editing ? 'Edit Langkah Kerja' : 'Tambah Langkah Kerja')
@section('eyebrow', 'Konten Situs · Langkah Kerja')

@section('actions')
    <a href="{{ route('admin.steps.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.steps.update', $step) : route('admin.steps.store') }}" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Detail langkah</h2>
                        <p>Nomor urut tampil otomatis di situs, jadi tidak perlu ditulis di judul.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield">
                        <label for="title">Judul langkah <span class="req">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $step->title) }}" required maxlength="120" placeholder="Contoh: Ngobrol & Gali Ide" class="@error('title') is-invalid @enderror">
                        @error('title')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="afield">
                        <label for="description">Deskripsi <span class="opt">opsional</span></label>
                        <textarea id="description" name="description" rows="5" maxlength="1000" placeholder="Jelaskan apa yang terjadi di langkah ini." class="@error('description') is-invalid @enderror">{{ old('description', $step->description) }}</textarea>
                        <p class="ahint">Maksimal 1.000 karakter. Gunakan bahasa sederhana dan berorientasi manfaat.</p>
                        @error('description')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <details class="en-block">
                        <summary class="en-block-title">English version <span class="en-tag">EN</span> <span class="en-block-hint">klik untuk buka</span></summary>
                        <div class="afield">
                            <label for="title_en">Step title (English)</label>
                            <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $step->title_en) }}" maxlength="120" class="@error('title_en') is-invalid @enderror">
                            @error('title_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="description_en">Description (English) <span class="opt">optional</span></label>
                            <textarea id="description_en" name="description_en" rows="5" maxlength="1000" class="@error('description_en') is-invalid @enderror">{{ old('description_en', $step->description_en) }}</textarea>
                            @error('description_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <p class="ahint">Kosongkan untuk memakai teks bahasa Indonesia.</p>
                    </details>
                </div>
            </section>
        </div>

        <aside class="form-side">
            <div class="form-side-sticky">
                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Publikasi</h2>
                            <p>Atur status dan urutan tampil.</p>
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
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $step->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? 'Simpan Perubahan' : 'Simpan Langkah' }}
                </button>
            </div>
        </aside>
    </form>
@endsection
