@extends('layouts.admin')

@php
    $editing = $service->exists;
    $isActive = session()->hasOldInput() ? (bool) old('is_active') : (bool) $service->is_active;
    $featuresValue = old('features', implode("\n", $service->features ?? []));
@endphp

@section('title', $editing ? 'Edit Layanan' : 'Tambah Layanan')
@section('eyebrow', 'Konten Situs · Layanan')

@section('actions')
    <a href="{{ route('admin.services.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.services.update', $service) : route('admin.services.store') }}" enctype="multipart/form-data" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Informasi layanan</h2>
                        <p>Judul, ringkasan, dan poin utama yang tampil di kartu layanan.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield">
                        <label for="title">Nama layanan <span class="req">*</span></label>
                        <input type="text" id="title" name="title" value="{{ old('title', $service->title) }}" required maxlength="120" placeholder="Contoh: Brand Identity & Strategy" class="@error('title') is-invalid @enderror">
                        @error('title')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield-row">
                        <div class="afield">
                            <label for="icon">Ikon</label>
                            <select id="icon" name="icon" class="@error('icon') is-invalid @enderror">
                                @foreach($icons as $value => $label)
                                    <option value="{{ $value }}" @selected(old('icon', $service->icon) === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            <p class="ahint">Tampil di kotak lime pada kartu layanan.</p>
                            @error('icon')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="price_label">Label harga / paket <span class="opt">opsional</span></label>
                            <input type="text" id="price_label" name="price_label" value="{{ old('price_label', $service->price_label) }}" maxlength="80" placeholder="Contoh: Mulai dari Rp2,5 jt" class="@error('price_label') is-invalid @enderror">
                            <p class="ahint">Kosongkan jika tidak ingin menampilkan harga.</p>
                            @error('price_label')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield">
                        <label for="excerpt">Ringkasan singkat <span class="opt">opsional</span></label>
                        <textarea id="excerpt" name="excerpt" rows="2" maxlength="500" placeholder="Satu kalimat yang menjelaskan nilai layanan ini." class="@error('excerpt') is-invalid @enderror">{{ old('excerpt', $service->excerpt) }}</textarea>
                        <p class="ahint">Tampil tebal di bawah judul layanan. Maksimal 500 karakter.</p>
                        @error('excerpt')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="description">Deskripsi lengkap <span class="opt">opsional</span></label>
                        <textarea id="description" name="description" rows="4" maxlength="5000" placeholder="Jelaskan apa yang dikerjakan dan untuk siapa layanan ini." class="@error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
                        @error('description')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="features">Poin layanan <span class="opt">satu per baris</span></label>
                        <textarea id="features" name="features" rows="4" maxlength="1500" placeholder="Riset & positioning brand&#10;Logo dan sistem visual&#10;Brand guideline siap pakai" class="@error('features') is-invalid @enderror">{{ $featuresValue }}</textarea>
                        <p class="ahint">Setiap baris menjadi item dengan ikon centang di kartu layanan.</p>
                        @error('features')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="en-block">
                        <p class="en-block-title">English version <span class="en-tag">EN</span></p>
                        <div class="afield">
                            <label for="title_en">Service name (English)</label>
                            <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $service->title_en) }}" maxlength="120" placeholder="e.g. Brand Identity & Strategy" class="@error('title_en') is-invalid @enderror">
                            @error('title_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="price_label_en">Price / package label (English) <span class="opt">optional</span></label>
                            <input type="text" id="price_label_en" name="price_label_en" value="{{ old('price_label_en', $service->price_label_en) }}" maxlength="80" class="@error('price_label_en') is-invalid @enderror">
                            @error('price_label_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="excerpt_en">Short summary (English) <span class="opt">optional</span></label>
                            <textarea id="excerpt_en" name="excerpt_en" rows="2" maxlength="500" class="@error('excerpt_en') is-invalid @enderror">{{ old('excerpt_en', $service->excerpt_en) }}</textarea>
                            @error('excerpt_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="description_en">Full description (English) <span class="opt">optional</span></label>
                            <textarea id="description_en" name="description_en" rows="4" maxlength="5000" class="@error('description_en') is-invalid @enderror">{{ old('description_en', $service->description_en) }}</textarea>
                            @error('description_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="features_en">Service points (English) <span class="opt">one per line</span></label>
                            <textarea id="features_en" name="features_en" rows="4" maxlength="1500" class="@error('features_en') is-invalid @enderror">{{ old('features_en', implode("\n", $service->features_en ?? [])) }}</textarea>
                            @error('features_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <p class="ahint">Kosongkan untuk memakai teks bahasa Indonesia.</p>
                    </div>
                </div>
            </section>

            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Contoh Layanan (Demo)</h2>
                        <p>Foto dan video yang muncul saat pengunjung mengklik tombol “Lihat contoh” pada kartu layanan.</p>
                    </div>
                </div>
                <div class="acard-body">
                    @if($service->exists && $service->media->isNotEmpty())
                        <div class="media-list">
                            @foreach($service->media as $mediaItem)
                                <div class="media-item">
                                    <div class="media-item-thumb">
                                        @if($mediaItem->type === 'video')
                                            {!! icon_svg('play') !!}
                                        @elseif($mediaItem->type === 'audio')
                                            {!! icon_svg('music') !!}
                                        @else
                                            <img src="{{ media_url($mediaItem->path) }}" alt="" loading="lazy">
                                        @endif
                                    </div>
                                    <div class="media-item-fields">
                                        <div class="afield-row">
                                            <div class="afield">
                                                <label for="media_caption_{{ $mediaItem->id }}">Keterangan (Indonesia)</label>
                                                <input type="text" id="media_caption_{{ $mediaItem->id }}" name="media_caption[{{ $mediaItem->id }}]" value="{{ old('media_caption.'.$mediaItem->id, $mediaItem->caption) }}" maxlength="160" placeholder="Contoh: Proyek Nyalakan Senja">
                                            </div>
                                            <div class="afield">
                                                <label for="media_caption_en_{{ $mediaItem->id }}">Caption (English)</label>
                                                <input type="text" id="media_caption_en_{{ $mediaItem->id }}" name="media_caption_en[{{ $mediaItem->id }}]" value="{{ old('media_caption_en.'.$mediaItem->id, $mediaItem->caption_en) }}" maxlength="160">
                                            </div>
                                        </div>
                                        @if($mediaItem->type === 'video' || $mediaItem->type === 'audio')
                                            <p class="ahint media-item-url">{{ $mediaItem->url ?: $mediaItem->path }}</p>
                                        @endif
                                        <label class="icheck icheck--danger">
                                            <input type="checkbox" name="media_remove[]" value="{{ $mediaItem->id }}">
                                            <span>Hapus contoh ini saat menyimpan</span>
                                        </label>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="ahint">Belum ada contoh. Tambahkan foto atau tautan video di bawah.</p>
                    @endif

                    <div class="afield">
                        <label for="media_images">Tambah contoh foto <span class="opt">bisa pilih beberapa</span></label>
                        <input type="file" id="media_images" name="media_images[]" accept="image/jpeg,image/png,image/webp" multiple>
                        <p class="ahint">JPG, PNG, atau WebP, maks 6 MB per foto. Maksimal 8 foto sekaligus.</p>
                        @error('media_images.*')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="new_image_caption">Keterangan untuk foto baru <span class="opt">opsional</span></label>
                        <input type="text" id="new_image_caption" name="new_image_caption" value="{{ old('new_image_caption') }}" maxlength="160" placeholder="Berlaku untuk semua foto yang diunggah sekarang">
                    </div>

                    <div class="afield">
                        <label for="new_video_files">Unggah video MP4 / WebM <span class="opt">opsional · maks 200 MB per file</span></label>
                        <input type="file" id="new_video_files" name="new_video_files[]" accept="video/mp4,video/webm,.mp4,.webm" multiple data-direct-upload data-kind="video" data-target="new_video_paths" data-sign-url="{{ route('admin.media.sign') }}">
                        <div class="ahint" data-direct-upload-list></div>
                        <p class="ahint">File dikirim langsung ke penyimpanan Supabase, jadi video besar tetap bisa diunggah lewat panel admin.</p>
                        @error('new_video_files.*')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="new_video_upload_caption">Keterangan video baru <span class="opt">opsional</span></label>
                        <input type="text" id="new_video_upload_caption" name="new_video_upload_caption" value="{{ old('new_video_upload_caption') }}" maxlength="160" placeholder="Berlaku untuk semua video yang diunggah sekarang">
                    </div>

                    <div class="afield">
                        <label for="new_audio_files">Unggah audio MP3 / M4A / WAV <span class="opt">opsional · maks 30 MB per file</span></label>
                        <input type="file" id="new_audio_files" name="new_audio_files[]" accept="audio/mpeg,audio/mp4,audio/wav,.mp3,.m4a,.wav" multiple data-direct-upload data-kind="audio" data-target="new_audio_paths" data-sign-url="{{ route('admin.media.sign') }}">
                        <div class="ahint" data-direct-upload-list></div>
                        <p class="ahint">Musik atau suara contoh. Diputar lewat pemutar audio di modal “Lihat contoh”.</p>
                        @error('new_audio_files.*')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="new_audio_upload_caption">Keterangan audio baru <span class="opt">opsional</span></label>
                        <input type="text" id="new_audio_upload_caption" name="new_audio_upload_caption" value="{{ old('new_audio_upload_caption') }}" maxlength="160" placeholder="Berlaku untuk semua audio yang diunggah sekarang">
                    </div>

                    <div class="afield">
                        <label>Contoh video <span class="opt">opsional</span></label>
                        <div class="video-rows" data-video-rows>
                            <div class="video-row" data-video-row>
                                <input type="text" name="new_video_url[]" placeholder="https://youtube.com/watch?v=... atau https://.../video.mp4" maxlength="500">
                                <input type="text" name="new_video_caption[]" placeholder="Keterangan video (opsional)" maxlength="160">
                            </div>
                        </div>
                        <button type="button" class="abtn abtn-ghost abtn-sm" data-add-video>{!! icon_svg('plus') !!} Tambah baris video</button>
                        <p class="ahint">Bisa YouTube, Vimeo, atau tautan file video MP4/WebM. Maksimal 6 video baru.</p>
                        @error('new_video_url.*')<p class="afield-error">{{ $message }}</p>@enderror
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
                            <input type="number" id="sort_order" name="sort_order" value="{{ old('sort_order', $service->sort_order ?? 0) }}" min="0" max="9999" class="@error('sort_order') is-invalid @enderror">
                            <p class="ahint">Angka kecil tampil lebih dulu.</p>
                            @error('sort_order')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </section>

                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Gambar layanan <span class="opt">opsional</span></h2>
                            <p>Jika diisi, gambar tampil di bagian atas kartu.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        @include('admin.partials.image-field', [
                            'name' => 'image',
                            'label' => 'Gambar layanan',
                            'value' => $service->image,
                            'hint' => 'JPG, PNG, atau WebP. Maks 4 MB. Rasio 16:9 disarankan.',
                        ])
                    </div>
                </section>

                <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">
                    {!! icon_svg('check') !!} {{ $editing ? 'Simpan Perubahan' : 'Simpan Layanan' }}
                </button>
            </div>
        </aside>
    </form>
@endsection
