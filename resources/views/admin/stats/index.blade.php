@extends('layouts.admin')

@section('title', 'Statistik')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.stats.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Statistik</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Atur angka pencapaian yang tampil di bagian <strong>Tentang</strong>. Gunakan data asli Monza Project — angka saat ini masih contoh.</p>
    </div>

    <div class="acard">
        @if($stats->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('bolt') !!}</span>
                <h2>Belum ada statistik</h2>
                <p>Tambahkan angka seperti jumlah proyek, tahun pengalaman, atau tingkat kepuasan klien.</p>
                <a href="{{ route('admin.stats.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Statistik</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Nilai</th>
                            <th>Label</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($stats as $stat)
                            <tr>
                                <td><span class="stat-big">{{ $stat->value }}</span></td>
                                <td><strong class="cell-strong">{{ $stat->label }}</strong></td>
                                <td><span class="order-pill">#{{ str_pad($stat->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="pill {{ $stat->is_active ? 'pill-on' : 'pill-off' }}">{{ $stat->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.stats.edit', $stat) }}" class="icon-btn" aria-label="Edit statistik {{ $stat->label }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.stats.destroy', $stat) }}" class="inline-form" data-confirm="Hapus statistik “{{ $stat->label }}”?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus statistik {{ $stat->label }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
