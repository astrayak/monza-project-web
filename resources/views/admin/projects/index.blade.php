@extends('layouts.admin')

@section('title', 'Proyek & Galeri')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.projects.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Foto Proyek</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Kelola foto dan cerita proyek yang tampil di bagian <strong>Karya terpilih</strong>. Setiap proyek bisa punya kategori, klien, tahun, dan deskripsi. Klik kartu di situs untuk membuka detailnya.</p>
    </div>

    <div class="acard">
        @if($projects->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('image') !!}</span>
                <h2>Belum ada proyek</h2>
                <p>Unggah foto karya pertama agar galeri situs mulai terisi.</p>
                <a href="{{ route('admin.projects.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Foto Proyek</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Proyek</th>
                            <th>Kategori</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($projects as $project)
                            <tr>
                                <td>
                                    <div class="cell-main">
                                        <span class="cell-thumb">
                                            @if($project->image)
                                                <img src="{{ media_url($project->image) }}" alt="" loading="lazy">
                                            @else
                                                {!! icon_svg('image') !!}
                                            @endif
                                        </span>
                                        <span class="cell-text">
                                            <strong>{{ $project->title }}</strong>
                                            <small>{{ $project->client ?: 'Tanpa nama klien' }}@if($project->year) · {{ $project->year }}@endif</small>
                                        </span>
                                    </div>
                                </td>
                                <td><span class="pill pill-neutral">{{ $project->category }}</span></td>
                                <td><span class="order-pill">#{{ str_pad($project->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <span class="pill {{ $project->is_active ? 'pill-on' : 'pill-off' }}">{{ $project->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                    @if($project->is_featured)
                                        <span class="pill pill-star">{!! icon_svg('star') !!} Unggulan</span>
                                    @endif
                                </td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.projects.edit', $project) }}" class="icon-btn" aria-label="Edit {{ $project->title }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.projects.destroy', $project) }}" class="inline-form" data-confirm="Hapus proyek “{{ $project->title }}”? Foto proyek juga akan dihapus.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus {{ $project->title }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
