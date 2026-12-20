@extends('layouts.admin')

@section('title', 'Log Aktivitas')
@section('eyebrow', 'Ringkasan')

@section('actions')
    <a href="{{ route('admin.dashboard') }}" class="abtn abtn-ghost">{!! icon_svg('chevron-left') !!} Dashboard</a>
@endsection

@section('content')
    <div class="page-intro">
        <p>Catatan kapan admin masuk (login), keluar (logout), atau sesi berakhir karena tidak aktif. Sesi dianggap tidak aktif setelah <strong>{{ (int) config('admin.idle_minutes', 30) }} menit</strong> tanpa aktivitas. Perangkat diambil dari info browser yang dipakai saat itu.</p>
    </div>

    <div class="acard">
        @if($logs->isEmpty())
            <div class="empty-admin">
                <span class="empty-admin-icon">{!! icon_svg('activity') !!}</span>
                <h2>Belum ada aktivitas tercatat</h2>
                <p>Log akan terisi otomatis setelah admin masuk atau keluar dari panel.</p>
            </div>
        @else
            <div class="atable-wrap">
                <table class="atable">
                    <thead>
                        <tr>
                            <th>Waktu</th>
                            <th>Aktivitas</th>
                            <th>Admin</th>
                            <th>Perangkat</th>
                            <th>Jam tidak aktif / keluar</th>
                            <th>Alamat IP</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($logs as $log)
                            <tr>
                                <td><span class="cell-strong">{{ $log->created_at?->locale(app()->getLocale())->translatedFormat('d M Y · H:i:s') }}</span></td>
                                <td>
                                    <span class="pill {{ $log->action === 'login' ? 'pill-on' : ($log->action === 'idle' ? 'pill-off' : 'pill-neutral') }}">
                                        {!! icon_svg($log->actionIcon()) !!} {{ $log->actionLabel() }}
                                    </span>
                                </td>
                                <td>
                                    <span class="cell-text">
                                        <strong>{{ $log->admin_name ?: '—' }}</strong>
                                        <small>{{ $log->admin_email }}</small>
                                    </span>
                                </td>
                                <td>
                                    @if($log->device)
                                        <span class="cell-text"><strong>{{ $log->device }}</strong></span>
                                    @else
                                        <span class="cell-quote">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if(in_array($log->action, ['logout', 'idle'], true))
                                        <span class="cell-text">
                                            <strong>{{ $log->created_at?->format('H:i:s') }}</strong>
                                            @if(isset($sessions[$log->id]))
                                                <small>Sesi aktif {{ $sessions[$log->id]['minutes'] }} menit</small>
                                            @endif
                                        </span>
                                    @else
                                        <span class="cell-quote">—</span>
                                    @endif
                                </td>
                                <td><span class="cell-quote">{{ $log->ip ?: '—' }}</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            @if($logs->hasPages())
                <div class="log-pager">
                    @if(! $logs->onFirstPage())
                        <a href="{{ $logs->previousPageUrl() }}" class="abtn abtn-ghost abtn-sm">{!! icon_svg('chevron-left') !!} {{ __('Sebelumnya') }}</a>
                    @endif
                    <span class="pill pill-neutral">{{ $logs->currentPage() }} / {{ $logs->lastPage() }}</span>
                    @if($logs->hasMorePages())
                        <a href="{{ $logs->nextPageUrl() }}" class="abtn abtn-ghost abtn-sm">{{ __('Berikutnya') }} {!! icon_svg('chevron-right') !!}</a>
                    @endif
                </div>
            @endif
        @endif
    </div>
@endsection
