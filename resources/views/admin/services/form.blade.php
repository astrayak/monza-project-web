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
                            <input type="text" id="price_label" name="price_label" value="{{ old('price_label', $service->price_label) }}" maxlength="80" placeholder="Contoh: Mulai dari Rp2,5 jt" class="@error('price_label') is-invalid @enderror" data-price-format>
                            <p class="ahint">Kosongkan jika tidak ingin menampilkan harga.</p>
                            @error('price_label')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield-row">
                        <div class="afield">
                            <label for="price_original">Harga asli <span class="opt">opsional</span></label>
                            <input type="text" id="price_original" name="price_original" value="{{ old('price_original', $service->price_original) }}" maxlength="80" placeholder="Contoh: 1,2jt atau Rp1.200.000" class="@error('price_original') is-invalid @enderror" data-price-original>
                            <p class="ahint">Boleh tulis 1,2jt, 1.200.000, atau Rp1.200.000. Otomatis jadi Rupiah.</p>
                            @error('price_original')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="discount_percent">Diskon (%) <span class="opt">opsional</span></label>
                            <input type="number" id="discount_percent" name="discount_percent" value="{{ old('discount_percent', $service->discount_percent) }}" min="0" max="100" step="0.01" placeholder="Contoh: 30" class="@error('discount_percent') is-invalid @enderror" data-discount-percent>
                            <p class="ahint">Harga diskon dihitung otomatis dari harga asli.</p>
                            @error('discount_percent')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="price_discount">Harga diskon <span class="opt">otomatis</span></label>
                            <input type="text" id="price_discount" name="price_discount" value="{{ old('price_discount', $service->price_discount) }}" maxlength="80" placeholder="Terisi otomatis" readonly data-price-discount>
                            <p class="ahint">Tampil sebagai harga utama dan harga asli dicoret.</p>
                            @error('price_discount')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield-row">
                        <div class="afield">
                            <label for="discount_label">Label diskon <span class="opt">opsional</span></label>
                            <input type="text" id="discount_label" name="discount_label" value="{{ old('discount_label', $service->discount_label) }}" maxlength="60" placeholder="Otomatis: Hemat 30%" class="@error('discount_label') is-invalid @enderror">
                            <p class="ahint">Kosongkan agar otomatis jadi “Hemat 30%”.</p>
                            @error('discount_label')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="promo_text">Promosi <span class="opt">opsional</span></label>
                            <input type="text" id="promo_text" name="promo_text" value="{{ old('promo_text', $service->promo_text) }}" maxlength="160" placeholder="Contoh: Promo akhir tahun, berlaku s/d 31 Des" class="@error('promo_text') is-invalid @enderror">
                            <p class="ahint">Tampil sebagai pita promo di kartu layanan.</p>
                            @error('promo_text')<p class="afield-error">{{ $message }}</p>@enderror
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
                        <textarea id="description" name="description" rows="3" maxlength="5000" placeholder="Jelaskan apa yang dikerjakan dan untuk siapa layanan ini." class="@error('description') is-invalid @enderror">{{ old('description', $service->description) }}</textarea>
                        @error('description')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <div class="afield">
                        <label for="features">Poin layanan <span class="opt">satu per baris</span></label>
                        <textarea id="features" name="features" rows="4" maxlength="1500" placeholder="Riset & positioning brand&#10;Logo dan sistem visual&#10;Brand guideline siap pakai" class="@error('features') is-invalid @enderror">{{ $featuresValue }}</textarea>
                        <p class="ahint">Setiap baris menjadi item dengan ikon centang di kartu layanan.</p>
                        @error('features')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>

                    <details class="en-block">
                        <summary class="en-block-title">English version <span class="en-tag">EN</span> <span class="en-block-hint">klik untuk buka</span></summary>
                        <div class="afield">
                            <label for="title_en">Service name (English)</label>
                            <input type="text" id="title_en" name="title_en" value="{{ old('title_en', $service->title_en) }}" maxlength="120" placeholder="e.g. Brand Identity & Strategy" class="@error('title_en') is-invalid @enderror">
                            @error('title_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="price_label_en">Price / package label (English) <span class="opt">optional</span></label>
                            <input type="text" id="price_label_en" name="price_label_en" value="{{ old('price_label_en', $service->price_label_en) }}" maxlength="80" class="@error('price_label_en') is-invalid @enderror" data-price-format>
                            @error('price_label_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield-row">
                            <div class="afield">
                                <label for="discount_label_en">Discount label (English) <span class="opt">optional</span></label>
                                <input type="text" id="discount_label_en" name="discount_label_en" value="{{ old('discount_label_en', $service->discount_label_en) }}" maxlength="60" class="@error('discount_label_en') is-invalid @enderror">
                                @error('discount_label_en')<p class="afield-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="afield">
                                <label for="promo_text_en">Promotion (English) <span class="opt">optional</span></label>
                                <input type="text" id="promo_text_en" name="promo_text_en" value="{{ old('promo_text_en', $service->promo_text_en) }}" maxlength="160" class="@error('promo_text_en') is-invalid @enderror">
                                @error('promo_text_en')<p class="afield-error">{{ $message }}</p>@enderror
                            </div>
                        </div>
                        <div class="afield">
                            <label for="excerpt_en">Short summary (English) <span class="opt">optional</span></label>
                            <textarea id="excerpt_en" name="excerpt_en" rows="2" maxlength="500" class="@error('excerpt_en') is-invalid @enderror">{{ old('excerpt_en', $service->excerpt_en) }}</textarea>
                            @error('excerpt_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="description_en">Full description (English) <span class="opt">optional</span></label>
                            <textarea id="description_en" name="description_en" rows="3" maxlength="5000" class="@error('description_en') is-invalid @enderror">{{ old('description_en', $service->description_en) }}</textarea>
                            @error('description_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="features_en">Service points (English) <span class="opt">one per line</span></label>
                            <textarea id="features_en" name="features_en" rows="4" maxlength="1500" class="@error('features_en') is-invalid @enderror">{{ old('features_en', implode("\n", $service->features_en ?? [])) }}</textarea>
                            @error('features_en')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <p class="ahint">Kosongkan untuk memakai teks bahasa Indonesia.</p>
                    </details>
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
                                        @php
                                            $replaceKind = in_array($mediaItem->type, ['video', 'audio'], true) ? $mediaItem->type : 'image';
                                            $replaceAccept = $replaceKind === 'video'
                                                ? 'video/mp4,video/webm,.mp4,.webm'
                                                : ($replaceKind === 'audio' ? 'audio/mpeg,audio/mp4,audio/wav,.mp3,.m4a,.wav' : 'image/jpeg,image/png,image/webp');
                                            $replaceLabel = $replaceKind === 'video' ? 'Potong & rasio video' : ($replaceKind === 'audio' ? 'Ganti audio' : 'Edit gambar');
                                        @endphp
                                        <div class="media-item-actions">
                                            <button type="button" class="abtn abtn-ghost abtn-sm" data-media-edit>Edit keterangan</button>
                                            <label class="abtn abtn-ghost abtn-sm media-edit-file-btn">
                                                {{ $replaceLabel }}
                                                <input type="file" class="media-replace-input" accept="{{ $replaceAccept }}" data-media-replace data-media-id="{{ $mediaItem->id }}" data-kind="{{ $replaceKind }}" data-sign-url="{{ route('admin.media.sign') }}">
                                            </label>
                                            <button type="button" class="abtn abtn-ghost abtn-sm media-delete-btn" data-media-delete data-media-url="{{ route('admin.services.media.destroy', ['service' => $service, 'media' => $mediaItem]) }}">Hapus contoh</button>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="ahint">Belum ada contoh. Tambahkan foto atau tautan video di bawah.</p>
                    @endif

                    <div class="media-upload-grid">
                        <div class="media-upload-card">
                            <label for="media_images">Foto contoh <span class="opt">maks 8 · 6 MB/foto</span></label>
                            <input type="file" id="media_images" name="media_images[]" accept="image/jpeg,image/png,image/webp" multiple data-crop-multiple data-crop-aspect="16:9">
                            <input type="text" id="new_image_caption" name="new_image_caption" value="{{ old('new_image_caption') }}" maxlength="160" placeholder="Keterangan foto baru (opsional)">
                            <input type="text" id="new_image_caption_en" name="new_image_caption_en" value="{{ old('new_image_caption_en') }}" maxlength="160" placeholder="Caption (English, otomatis)">
                            @error('media_images.*')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="media-upload-card">
                            <label for="new_video_files">Video MP4 / WebM <span class="opt">maks 48 MB</span></label>
                            <label for="new_video_target_mb" class="video-target-label">Ukuran video setelah kompres</label>
                            <select id="new_video_target_mb" data-video-target>
                                @foreach([10, 15, 20, 25, 30, 38] as $targetMb)
                                    <option value="{{ $targetMb }}" @selected($targetMb === 38)>{{ $targetMb }} MB</option>
                                @endforeach
                            </select>
                            <input type="file" id="new_video_files" name="new_video_files[]" accept="video/mp4,video/webm,.mp4,.webm" multiple data-direct-upload data-kind="video" data-target="new_video_paths" data-sign-url="{{ route('admin.media.sign') }}">
                            @foreach((array) old('new_video_paths', []) as $oldVideoPath)
                                <input type="hidden" name="new_video_paths[]" value="{{ $oldVideoPath }}">
                            @endforeach
                            <div class="ahint" data-direct-upload-list></div>
                            <p class="ahint">Saat video dipilih, editor “Potong & atur rasio” langsung terbuka. Atur durasi dan rasio, lalu klik “Potong & unggah”. Video langsung diunggah; setelah selesai klik Simpan.</p>
                            <input type="text" id="new_video_upload_caption" name="new_video_upload_caption" value="{{ old('new_video_upload_caption') }}" maxlength="160" placeholder="Keterangan video baru (opsional)">
                            <input type="text" id="new_video_upload_caption_en" name="new_video_upload_caption_en" value="{{ old('new_video_upload_caption_en') }}" maxlength="160" placeholder="Caption (English, otomatis)">
                            @error('new_video_files.*')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="media-upload-card">
                            <label for="new_audio_files">Audio MP3 / M4A / WAV <span class="opt">maks 30 MB</span></label>
                            <input type="file" id="new_audio_files" name="new_audio_files[]" accept="audio/mpeg,audio/mp4,audio/wav,.mp3,.m4a,.wav" multiple data-direct-upload data-kind="audio" data-target="new_audio_paths" data-sign-url="{{ route('admin.media.sign') }}">
                            @foreach((array) old('new_audio_paths', []) as $oldAudioPath)
                                <input type="hidden" name="new_audio_paths[]" value="{{ $oldAudioPath }}">
                            @endforeach
                            <div class="ahint" data-direct-upload-list></div>
                            <input type="text" id="new_audio_upload_caption" name="new_audio_upload_caption" value="{{ old('new_audio_upload_caption') }}" maxlength="160" placeholder="Keterangan audio baru (opsional)">
                            <input type="text" id="new_audio_upload_caption_en" name="new_audio_upload_caption_en" value="{{ old('new_audio_upload_caption_en') }}" maxlength="160" placeholder="Caption (English, otomatis)">
                            @error('new_audio_files.*')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>

                        <details class="media-link-details">
                            <summary>Tambah contoh lewat tautan video (YouTube / Vimeo / MP4)</summary>
                            <div class="video-rows" data-video-rows>
                                <div class="video-row" data-video-row>
                                    <input type="text" name="new_video_url[]" placeholder="https://youtube.com/watch?v=... atau https://.../video.mp4" maxlength="500">
                                    <input type="text" name="new_video_caption[]" placeholder="Keterangan video (opsional)" maxlength="160">
                                    <input type="text" name="new_video_caption_en[]" placeholder="Caption (English, otomatis)" maxlength="160">
                                </div>
                            </div>
                            <button type="button" class="abtn abtn-ghost abtn-sm" data-add-video>{!! icon_svg('plus') !!} Tambah baris video</button>
                            @error('new_video_url.*')<p class="afield-error">{{ $message }}</p>@enderror
                        </details>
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
                            'hint' => 'JPG, PNG, atau WebP. Maks 4 MB. Bisa dipotong dengan rasio 16:9, 9:16, dan lainnya.',
                            'aspect' => '16:9',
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
