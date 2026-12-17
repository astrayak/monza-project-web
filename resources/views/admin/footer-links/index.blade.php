@extends('layouts.admin')

@section('title', 'Menu Footer')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.footer-links.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} {{ __('Tambah Menu') }}</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Atur menu <strong>Terhubung</strong> di footer situs. Tambahkan tautan dan media sosial apa saja: WhatsApp, Instagram, TikTok, YouTube, email, atau tautan lain. Admin bebas menambah, mengubah urutan, dan menonaktifkan tautan.</p>
    </div>

    <div class="acard">
        @if($links->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('link') !!}</span>
                <h2>Belum ada menu footer</h2>
                <p>Tambahkan tautan pertama agar pengunjung mudah terhubung dengan Monza Project.</p>
                <a href="{{ route('admin.footer-links.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} {{ __('Tambah Menu') }}</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Tautan</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($links as $link)
                            <tr>
                                <td>
                                    <div class="cell-main">
                                        <span class="cell-thumb cell-thumb--icon">{!! icon_svg($link->icon) !!}</span>
                                        <span class="cell-text">
                                            <strong>{{ $link->label }}</strong>
                                            <small>{{ $link->label_en ?: '—' }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td><span class="cell-quote">{{ \Illuminate\Support\Str::limit($link->url, 52) }}</span></td>
                                <td><span class="order-pill">#{{ str_pad($link->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="pill {{ $link->is_active ? 'pill-on' : 'pill-off' }}">{{ $link->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.footer-links.edit', $link) }}" class="icon-btn" aria-label="Edit {{ $link->label }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.footer-links.destroy', $link) }}" class="inline-form" data-confirm="Hapus menu {{ $link->label }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus {{ $link->label }}" title="Hapus">{!! icon_svg('trash') !!}</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
@endsection
