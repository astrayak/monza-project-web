@extends('layouts.admin')

@section('title', 'Testimoni')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.testimonials.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Testimoni</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Kelola cerita dan penilaian klien yang tampil di bagian <strong>Kata klien</strong>. Jika foto klien tidak diunggah, situs otomatis menampilkan inisial nama.</p>
    </div>

    <div class="acard">
        @if($testimonials->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('message') !!}</span>
                <h2>Belum ada testimoni</h2>
                <p>Tambahkan kutipan dari klien agar calon pelanggan lebih yakin.</p>
                <a href="{{ route('admin.testimonials.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Testimoni</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable atable--wide">
                    <thead>
                        <tr>
                            <th>Klien</th>
                            <th>Kutipan</th>
                            <th>Rating</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($testimonials as $testimonial)
                            <tr>
                                <td>
                                    <div class="cell-main">
                                        <span class="cell-avatar">
                                            @if($testimonial->avatar)
                                                <img src="{{ media_url($testimonial->avatar) }}" alt="" loading="lazy">
                                            @else
                                                {{ initials($testimonial->name) }}
                                            @endif
                                        </span>
                                        <span class="cell-text">
                                            <strong>{{ $testimonial->name }}</strong>
                                            <small>{{ $testimonial->role ?: 'Tanpa keterangan' }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td><span class="cell-quote">“{{ \Illuminate\Support\Str::limit($testimonial->quote, 90) }}”</span></td>
                                <td><span class="rating-pill">{!! icon_svg('star') !!} {{ $testimonial->rating }}/5</span></td>
                                <td><span class="order-pill">#{{ str_pad($testimonial->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td><span class="pill {{ $testimonial->is_active ? 'pill-on' : 'pill-off' }}">{{ $testimonial->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.testimonials.edit', $testimonial) }}" class="icon-btn" aria-label="Edit testimoni {{ $testimonial->name }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.testimonials.destroy', $testimonial) }}" class="inline-form" data-confirm="Hapus testimoni dari “{{ $testimonial->name }}”?">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus testimoni {{ $testimonial->name }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
