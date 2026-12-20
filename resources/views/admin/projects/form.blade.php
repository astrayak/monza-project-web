@extends('layouts.admin')

@php
    $editing = $project->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $project->is_active;
    $isFeatured = session()->hasOldInput() ? (bool) old('is_featured') : (bool) $project->is_featured;
@endphp

@section('title', $editing ? 'Edit Proyek' : 'Tambah Foto Proyek')
@section('eyebrow', 'Konten Situs · Proyek & Galeri')

@section('actions')
    <a href="{{ route('admin.projects.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.projects.update', $project) : route('admin.projects.store') }}" enctype="multipart/form-data" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Cerita proyek</h2>
                        <p>Tampil di kartu galeri dan di jendela detail saat kartu diklik.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield">
                        <label for="title">Judul proyek <span class="req">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $project->title) }}" required maxlength="140" placeholder="Contoh: Nyalakan Senja" class="@error('title') is-invalid @enderror">
                        @error('title')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield-row">
                        <div class="afield">
                            <label for="category">Kategori <span class="req">*</span></label>
                            <input type="text" id="category" name="category" value="{{ old('category', $project->category) }}" required maxlength="60" list="categoryOptions" placeholder="Pilih atau ketik kategori baru" class="@error('category') is-invalid @enderror">
                            <datalist id="categoryOptions">
                                @foreach($categories as $category)
                                    <option value="{{ $category }}"></option>
                                @endforeach
                            </datalist>
                            <p class="ahint">Kategori yang sama otomatis dikelompokkan di tombol filter galeri.</p>
                            @error('category')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="client">Nama klien <span class="opt">opsional</span></label>
                            <input type="text" id="client" name="client" value="{{ old('client', $project->client) }}" maxlength="120" placeholder="Contoh: Panggung Kota" class="@error('client') is-invalid @enderror">
                            @error('client')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield afield--narrow">
                        <label for="year">Tahun <span class="opt">opsional</span></label>
                        <input type="text" id="year" name="year" value="{{ old('year', $project->year) }}" maxlength="12" placeholder="2026" class="@error('year') is-invalid @enderror">
                        @error('year')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="description">Deskripsi proyek <span class="opt">opsional</span></label>
                        <textarea id="description" name="description" rows="4" maxlength="2000" placeholder="Ceritakan tantangan, apa yang Monza Project kerjakan, dan hasilnya." class="@error('description') is-invalid @enderror">{{ old('description', $project->description) }}</textarea>
                        <p class="ahint">Maksimal 2.000 karakter. Tampil di jendela detail proyek.</p>
                        @error('description')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <details class="en-block">
                        <summary class="en-block-title">English version <span class="en-tag">EN</span> <span class="en-block-hint">klik untuk buka</span></summary>
                        <div class="afield">
                            <label for="title_en">Project title (English)</label>
                            <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $project->title_en) }}" maxlength="140" class="@error('title_en') is-invalid @enderror">
                            @error('title_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="category_en">Category (English)</label>
                            <input type="text" id="category_en" name="category_en" value="{{ old('category_en', $project->category_en) }}" maxlength="60" class="@error('category_en') is-invalid @enderror">
                            @error('category_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="description_en">Project description (English) <span class="opt">optional</span></label>
                            <textarea id="description_en" name="description_en" rows="5" maxlength="2000" class="@error('description_en') is-invalid @enderror">{{ old('description_en', $project->description_en) }}</textarea>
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
                            <p>Atur status, label unggulan, dan urutan.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <label class="atoggle">
                            <input type="checkbox" name="is_active" value="1" @checked($isActive)>
                            <span class="atoggle-track" aria-hidden="true"><span></span></span>
                            <span class="atoggle-text"><strong>Tampilkan di situs</strong><small>Nonaktifkan untuk menyembunyikan sementara.</small></span>
                        </label>

                        <label class="atoggle">
                            <input type="checkbox" name="is_featured" value="1" @checked($isFeatured)>
                            <span class="atoggle-track" aria-hidden="true"><span></span></span>
                            <span class="atoggle-text"><strong>Tandai unggulan</strong><small>Menampilkan badge “Unggulan” di kartu proyek.</small></span>
                        </label>

                        <div class="afield afield--compact">
                            <label for="sort_order">Urutan tampil</label>
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $project->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Foto proyek @if(! $editing)<span class="req">*</span>@endif</h2>
                            <p>Foto utama yang tampil di kartu galeri.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        @include('admin.partials.image-field', [
                            'name' => 'image',
                            'label' => 'Foto proyek',
                            'value' => $project->image,
                            'aspect' => '4:3',
                            'hint' => ($editing ? 'Biarkan kosong jika tidak ingin mengganti foto.' : 'Wajib untuk proyek baru.').' JPG, PNG, atau WebP. Maks 6 MB. Bisa dipotong dengan rasio 4:3, 16:9, 9:16, dan lainnya.',
                        ])
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? 'Simpan Perubahan' : 'Simpan Proyek' }}
                </button>
            </div>
        </aside>
    </form>
@endsection
