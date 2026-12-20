@extends('layouts.admin')

@section('title', 'Layanan')
@section('eyebrow', 'Konten Situs')

@section('actions')
    <a href="{{ route('admin.services.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Layanan</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Atur kartu layanan yang tampil di bagian <strong>Layanan</strong>. Urutan kecil tampil lebih dulu. Layanan nonaktif tetap tersimpan, tetapi tidak muncul di situs.</p>
    </div>

    <div class="acard">
        @if($services->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('sparkles') !!}</span>
                <h2>Belum ada layanan</h2>
                <p>Tambahkan layanan pertama agar pengunjung tahu apa yang bisa Monza Project bantu.</p>
                <a href="{{ route('admin.services.create') }}" class="abtn abtn-primary">{!! icon_svg('plus') !!} Tambah Layanan</a>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Layanan</th>
                            <th>Label harga</th>
                            <th>Contoh</th>
                            <th>Urutan</th>
                            <th>Status</th>
                            <th class="th-actions">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($services as $service)
                            <tr>
                                <td>
                                    <div class="cell-main">
                                        <span class="cell-thumb cell-thumb--icon">{!! icon_svg($service->icon) !!}</span>
                                        <span class="cell-text">
                                            <strong>{{ $service->title }}</strong>
                                            <small>{{ $service->excerpt ? \Illuminate\Support\Str::limit($service->excerpt, 78) : 'Tanpa ringkasan' }}</small>
                                        </span>
                                    </div>
                                </td>
                                <td>
                                    @if($service->price_discount)
                                        <span class="cell-text">
                                            <strong>{{ \App\Models\Service::formatPriceText($service->price_discount) }}</strong>
                                            <small>
                                                @if($service->price_original)<s>{{ \App\Models\Service::formatPriceText($service->price_original) }}</s>@endif
                                                {{ $service->discountText() ? '· '.$service->discountText() : '' }}
                                                {{ $service->promo_text ? '· '.$service->promo_text : '' }}
                                            </small>
                                        </span>
                                    @elseif($service->price_label || $service->price_original)
                                        <span class="pill pill-neutral">{{ \App\Models\Service::formatPriceText($service->price_label ?: $service->price_original) }}</span>
                                    @else
                                        <span class="muted">—</span>
                                    @endif
                                </td>
                                <td><span class="pill pill-neutral">{{ $service->media_count }} demo</span></td>
                                <td><span class="order-pill">#{{ str_pad($service->sort_order, 2, '0', STR_PAD_LEFT) }}</span></td>
                                <td>
                                    <span class="pill {{ $service->is_active ? 'pill-on' : 'pill-off' }}">{{ $service->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                                </td>
                                <td class="td-actions">
                                    <a href="{{ route('admin.services.edit', $service) }}" class="icon-btn" aria-label="Edit {{ $service->title }}" title="Edit">{!! icon_svg('edit') !!}</a>
                                    <form method="POST" action="{{ route('admin.services.destroy', $service) }}" class="inline-form" data-confirm="Hapus layanan “{{ $service->title }}”? Tindakan ini tidak bisa dibatalkan.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="icon-btn icon-btn--danger" aria-label="Hapus {{ $service->title }}" title="Hapus">{!! icon_svg('trash') !!}</button>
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
