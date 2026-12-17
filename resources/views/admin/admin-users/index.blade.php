@extends('layouts.admin')

@section('title', 'Data Admin')
@section('eyebrow', 'Pengaturan')

@section('actions')
    <a href="{{ route('admin.admin-users.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} {{ __('Tambah Admin') }}</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Kelola akun superadmin yang bisa masuk ke panel rahasia <code>/{{ config('admin.path') }}</code>. Semua akun di sini punya akses penuh. Akun yang sedang dipakai tidak bisa dihapus.</p>
    </div>

    <div class="acard">
        <div class="atable-wrap">
            <table class="atable">
                <thead>
                    <tr>
                        <th>Admin</th>
                        <th>Email</th>
                        <th>Status</th>
                        <th class="th-actions">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($admins as $adminItem)
                        <tr>
                            <td>
                                <div class="cell-main">
                                    <span class="cell-avatar">
                                        @if($adminItem->avatar)
                                            <img src="{{ media_url($adminItem->avatar) }}" alt="">
                                        @else
                                            {{ initials($adminItem->name) }}
                                        @endif
                                    </span>
                                    <span class="cell-text">
                                        <strong>{{ $adminItem->name }}</strong>
                                        <small>Superadmin sejak {{ $adminItem->created_at?->locale(app()->getLocale())->translatedFormat('d M Y') }}</small>
                                    </span>
                                </div>
                            </td>
                            <td><span class="cell-strong">{{ $adminItem->email }}</span></td>
                            <td>
                                @if($adminItem->id === $currentId)
                                    <span class="pill pill-on">Sesi ini</span>
                                @else
                                    <span class="pill pill-neutral">Superadmin</span>
                                @endif
                            </td>
                            <td class="td-actions">
                                <a href="{{ route('admin.admin-users.edit', $adminItem) }}" class="icon-btn" aria-label="Edit {{ $adminItem->name }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                @if($adminItem->id !== $currentId)
                                    <form method="POST" action="{{ route('admin.admin-users.destroy', $adminItem) }}" class="inline-form" data-confirm="Hapus akun admin {{ $adminItem->email }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus {{ $adminItem->name }}" title="Hapus">{!! icon_svg('trash') !!}</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
