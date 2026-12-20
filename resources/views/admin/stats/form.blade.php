@extends('layouts.admin')

@php
    $editing = $stat->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $stat->is_active;
@endphp

@section('title', $editing ? 'Edit Statistik' : 'Tambah Statistik')
@section('eyebrow', 'Konten Situs · Statistik')

@section('actions')
    <a href="{{ route('admin.stats.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.stats.update', $stat) : route('admin.stats.store') }}" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Angka pencapaian</h2>
                        <p>Contoh format: <code>48+</code>, <code>98%</code>, atau <code>5+</code>.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="value">Nilai <span class="req">*</span></label>
                            <input type="text" id="value" name="value" value="{{ old('value', $stat->value) }}" required maxlength="20" placeholder="Contoh: 48+" class="@error('value') is-invalid @enderror">
                            <p class="ahint">Angka di awal nilai akan dianimasikan saat pengunjung menggulir ke bagian ini.</p>
                            @error('value')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="label">Label <span class="req">*</span></label>
                            <input type="text" id="label" name="label" value="{{ old('label', $stat->label) }}" required maxlength="80" placeholder="Contoh: Proyek selesai" class="@error('label') is-invalid @enderror">
                            @error('label')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <details class="en-block">
                        <summary class="en-block-title">English version <span class="en-tag">EN</span> <span class="en-block-hint">klik untuk buka</span></summary>
                        <div class="afield">
                            <label for="label_en">Label (English)</label>
                            <input type="text" id="label_en" name="label_en" value="{{ old('label_en', $stat->label_en) }}" maxlength="80" class="@error('label_en') is-invalid @enderror">
                            @error('label_en')<p class="afield-error">{{ $message }}</p>@enderror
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
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $stat->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? 'Simpan Perubahan' : 'Simpan Statistik' }}
                </button>
            </div>
        </aside>
    </form>
@endsection
