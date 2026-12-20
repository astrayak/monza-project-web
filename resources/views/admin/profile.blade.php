@extends('layouts.admin')

@section('title', 'Akun Saya')
@section('eyebrow', 'Pengaturan')

@section('content')
    <div class="page-intro">
        <p>Perbarui nama, email, dan password akun admin. Gunakan password yang kuat dan jangan bagikan akses panel kepada orang yang tidak berwenang.</p>
    </div>

    <form method="POST" action="{{ route('admin.profile.update') }}" class="form-layout" enctype="multipart/form-data" novalidate>
        @csrf
        @method('PUT')

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Informasi akun</h2>
                        <p>Nama dan email yang dipakai untuk masuk ke panel.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="name">Nama lengkap <span class="req">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $admin->name) }}" required maxlength="100" autocomplete="name" class="@error('name') is-invalid @enderror">
                            @error('name')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="email">Email admin <span class="req">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $admin->email) }}" required maxlength="150" autocomplete="username" class="@error('email') is-invalid @enderror">
                            @error('email')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>
            </section>

            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Foto profil</h2>
                        <p>Foto tampil di pojok kanan atas panel dan di daftar Data Admin. Kosongkan jika tidak ingin mengganti.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield">
                        @include('admin.partials.image-field', [
                            'name' => 'avatar',
                            'label' => 'Foto profil',
                            'value' => $admin->avatar ?? '',
                            'aspect' => '1:1',
                            'hint' => 'JPG, PNG, atau WebP. Maksimal 4 MB. Bisa dipotong persegi (1:1).',
                            'removeName' => 'remove_avatar',
                        ])
                    </div>
                </div>
            </section>

            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Ganti password</h2>
                        <p>Kosongkan bagian ini jika tidak ingin mengganti password.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield">
                        <label for="current_password">Password saat ini</label>
                        <div class="password-wrap">
                            <input type="password" id="current_password" name="current_password" autocomplete="current-password" placeholder="Wajib diisi jika mengganti password" class="@error('current_password') is-invalid @enderror">
                            <button type="button" class="password-toggle" data-password-toggle data-password-target="current_password" aria-label="Tampilkan password">{!! icon_svg('eye') !!}</button>
                        </div>
                        @error('current_password')<p class="afield-error">{{ $message }}</p>@enderror
                    </div>
                    <div class="afield-row">
                        <div class="afield">
                            <label for="password">Password baru</label>
                            <div class="password-wrap">
                                <input type="password" id="password" name="password" autocomplete="new-password" placeholder="Minimal 8 karakter" class="@error('password') is-invalid @enderror">
                                <button type="button" class="password-toggle" data-password-toggle data-password-target="password" aria-label="Tampilkan password">{!! icon_svg('eye') !!}</button>
                            </div>
                            @error('password')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="password_confirmation">Ulangi password baru</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" placeholder="Ketik ulang password baru">
                        </div>
                    </div>
                    <p class="ahint">Gunakan minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</p>
                </div>
            </section>
        </div>

        <aside class="form-side">
            <div class="form-side-sticky">
                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Simpan perubahan</h2>
                            <p>Perubahan akun langsung berlaku setelah disimpan.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">{!! icon_svg('check') !!} Simpan Perubahan</button>
                    </div>
                </section>

                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Alamat panel admin</h2>
                            <p>Halaman ini tidak ditautkan dari situs publik.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <div class="info-tile">
                            <span class="info-tile-icon">{!! icon_svg('shield') !!}</span>
                            <div>
                                <strong>Simpan alamat ini baik-baik</strong>
                                <code>{{ route('admin.login') }}</code>
                            </div>
                        </div>
                        <p class="ahint">Untuk mengganti alamat panel, ubah nilai <code>ADMIN_PATH</code> di file <code>.env</code>.</p>
                    </div>
                </section>
            </div>
        </aside>
    </form>
@endsection
