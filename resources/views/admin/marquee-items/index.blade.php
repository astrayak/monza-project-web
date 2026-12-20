@extends('layouts.admin')

@section('title', 'Teks Slider')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.marquee-items.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Teks</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Atur tulisan yang berjalan di pita <strong>slider berwarna aksen</strong> di bawah bagian hero. Tambah, ubah, urutkan, atau nonaktifkan teks kapan saja. Setiap teks bisa punya versi bahasa Inggris.</p>
    </div>

    <div class="acard">
        @if($items->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('activity') !!}</span>
                <h2>Belum ada teks slider</h2>
                <p>Tambahkan teks pertama agar pita slider tampil di situs.</p>
                <a href="{{ route('admin.marquee-items.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Teks</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Teks</th>
                            <th>English</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($items as $item)
                            <tr>
                                <td><strong>{{ $item->text }}</strong></td>
                                <td><span class="cell-quote">{{ $item->text_en ?: '—' }}</span></td>
                                <td><span class="order-pill">#{{ str_pad($item->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="pill {{ $item->is_active ? 'pill-on' : 'pill-off' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.marquee-items.edit', $item) }}" class="icon-btn" aria-label="Edit {{ $item->text }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.marquee-items.destroy', $item) }}" class="inline-form" data-confirm="Hapus teks slider {{ $item->text }}?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus {{ $item->text }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
