@extends('layouts.admin')

@php
    $editing = $testimonial->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $testimonial->is_active;
@endphp

@section('title', $editing ? 'Edit Testimoni' : 'Tambah Testimoni')
@section('eyebrow', 'Konten Situs · Testimoni')

@section('actions')
    <a href="{{ route('admin.testimonials.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}" enctype="multipart/form-data" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Isi testimoni</h2>
                        <p>Tulis kutipan apa adanya. Panjang ideal 2–3 kalimat.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="name">Nama klien <span class="req">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $testimonial->name) }}" required maxlength="100" placeholder="Contoh: Raka Pratama" class="@error('name') is-invalid @enderror">
                            @error('name')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="role">Jabatan / perusahaan <span class="opt">opsional</span></label>
                            <input type="text" id="role" name="role" value="{{ old('role', $testimonial->role) }}" maxlength="150" placeholder="Contoh: Founder, Kopi Rangkas" class="@error('role') is-invalid @enderror">
                            @error('role')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield">
                        <label for="quote">Kutipan testimoni <span class="req">*</span></label>
                        <textarea id="quote" name="quote" rows="5" required maxlength="1000" placeholder="Tulis pengalaman klien bekerja sama dengan Monza Project." class="@error('quote') is-invalid @enderror">{{ old('quote', $testimonial->quote) }}</textarea>
                        <p class="ahint">Maksimal 1.000 karakter. Jangan gunakan tanda kutip di awal dan akhir — situs menambahkannya otomatis.</p>
                        @error('quote')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <details class="en-block">
                        <summary class="en-block-title">English version <span class="en-tag">EN</span> <span class="en-block-hint">klik untuk buka</span></summary>
                        <div class="afield">
                            <label for="role_en">Role / company (English)</label>
                            <input type="text" id="role_en" name="role_en" value="{{ old('role_en', $testimonial->role_en) }}" maxlength="150" class="@error('role_en') is-invalid @enderror">
                            @error('role_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="quote_en">Testimonial quote (English)</label>
                            <textarea id="quote_en" name="quote_en" rows="5" maxlength="1000" class="@error('quote_en') is-invalid @enderror">{{ old('quote_en', $testimonial->quote_en) }}</textarea>
                            @error('quote_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <p class="ahint">Kosongkan untuk memakai teks bahasa Indonesia.</p>
                    </details>

                    <div class="afield afield--narrow">
                        <label for="rating">Rating <span class="req">*</span></label>
                        <select id="rating" name="rating" class="@error('rating') is-invalid @enderror">
                            @foreach([5 => '5 — Luar biasa', 4 => '4 — Sangat baik', 3 => '3 — Baik', 2 => '2 — Cukup', 1 => '1 — Kurang'] as $value => $label)
                                <option value="{{ $value }}" @selected((int) old('rating', $testimonial->rating ?? 5) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('rating')<p class="afield-error">{{ $message }}</p>@enderror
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
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $testimonial->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Foto klien <span class="opt">opsional</span></h2>
                            <p>Kosongkan untuk memakai inisial nama.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        @include('admin.partials.image-field', [
                            'name' => 'avatar',
                            'label' => 'Foto klien',
                            'value' => $testimonial->avatar,
                            'aspect' => '1:1',
                            'hint' => 'JPG, PNG, atau WebP. Maks 2 MB. Bisa dipotong persegi (1:1) atau rasio lain.',
                        ])
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? 'Simpan Perubahan' : 'Simpan Testimoni' }}
                </button>
            </div>
        </aside>
    </form>
@endsection
