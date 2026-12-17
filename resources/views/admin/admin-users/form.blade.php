@extends('layouts.admin')

@php
    $editing = $adminUser->exists;
@endphp

@section('title', $editing ? 'Edit Admin' : 'Tambah Admin')
@section('eyebrow', 'Pengaturan · Data Admin')

@section('actions')
    <a href="{{ route('admin.admin-users.index') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Kembali</a>
@endsection

@section('content')
    <form method="POST" action="{{ $editing ? route('admin.admin-users.update', $adminUser) : route('admin.admin-users.store') }}" class="form-layout" novalidate>
        @csrf
        @if($editing)
            @method('PUT')
        @endif

        <div class="form-main">
            <section class="acard">
                <div class="acard-head">
                    <div>
                        <h2>Akun superadmin</h2>
                        <p>Akun ini bisa masuk lewat halaman panel rahasia dan mengatur semua konten situs.</p>
                    </div>
                </div>
                <div class="acard-body">
                    <div class="afield-row">
                        <div class="afield">
                            <label for="name">Nama lengkap <span class="req">*</span></label>
                            <input type="text" id="name" name="name" value="{{ old('name', $adminUser->name) }}" required maxlength="100" placeholder="Contoh: Raka Pratama" class="@error('name') is-invalid @enderror">
                            @error('name')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="email">Email admin <span class="req">*</span></label>
                            <input type="email" id="email" name="email" value="{{ old('email', $adminUser->email) }}" required maxlength="150" placeholder="nama@monzaproject.id" autocomplete="off" class="@error('email') is-invalid @enderror">
                            @error('email')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                    </div>

                    <div class="afield-row">
                        <div class="afield">
                            <label for="password">Password baru @if(! $editing)<span class="req">*</span>@else <span class="opt">opsional</span> @endif</label>
                            <div class="password-wrap">
                                <input type="password" id="password" name="password" @if(! $editing) required @endif autocomplete="new-password" placeholder="Minimal 8 karakter" class="@error('password') is-invalid @enderror">
                                <button type="button" class="password-toggle" data-password-toggle data-password-target="password" aria-label="Tampilkan password">{!! icon_svg('eye') !!}</button>
                            </div>
                            @error('password')<p class="afield-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="afield">
                            <label for="password_confirmation">Ulangi password</label>
                            <input type="password" id="password_confirmation" name="password_confirmation" @if(! $editing) required @endif autocomplete="new-password" placeholder="Ketik ulang password">
                        </div>
                    </div>
                    <p class="ahint">@if($editing) Kosongkan password jika tidak ingin menggantinya. @endif Gunakan minimal 8 karakter dengan kombinasi huruf, angka, dan simbol.</p>
                </div>
            </section>
        </div>

        <aside class="form-side">
            <div class="form-side-sticky">
                <section class="acard">
                    <div class="acard-head">
                        <div>
                            <h2>Simpan</h2>
                            <p>Akun baru langsung bisa dipakai masuk setelah disimpan.</p>
                        </div>
                    </div>
                    <div class="acard-body">
                        <button type="submit" class="abtn abtn-primary abtn-block abtn-lg">{!! icon_svg('check') !!} {{ $editing ? __('Simpan Perubahan') : __('Simpan') }}</button>
                    </div>
                </section>
            </div>
        </aside>
    </form>
@endsection
