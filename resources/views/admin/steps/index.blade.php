@extends('layouts.admin')

@section('title', 'Langkah Kerja')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.steps.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Langkah</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Atur langkah proses yang tampil di bagian <strong>Cara kerja</strong>. Nomor langkah (01, 02, …) dibuat otomatis sesuai urutan.</p>
    </div>

    <div class="acard">
        @if($steps->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('layout') !!}</span>
                <h2>Belum ada langkah kerja</h2>
                <p>Tambahkan langkah pertama untuk menjelaskan alur kerja Monza Project.</p>
                <a href="{{ route('admin.steps.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Langkah</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Langkah</th>
                            <th>Deskripsi</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($steps as $step)
                            <tr>
                                <td>
                                    <div class="cell-main">
                                        <span class="cell-thumb cell-thumb--num">{{ str_pad($loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                        <span class="cell-text"><strong>{{ $step->title }}</strong></span>
                                    </div>
                                </td>
                                <td><span class="cell-quote">{{ $step->description ? \Illuminate\Support\Str::limit($step->description, 90) : '—' }}</span></td>
                                <td><span class="order-pill">#{{ str_pad($step->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="pill {{ $step->is_active ? 'pill-on' : 'pill-off' }}">{{ $step->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.steps.edit', $step) }}" class="icon-btn" aria-label="Edit langkah {{ $step->title }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.steps.destroy', $step) }}" class="inline-form" data-confirm="Hapus langkah “{{ $step->title }}”?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus langkah {{ $step->title }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
