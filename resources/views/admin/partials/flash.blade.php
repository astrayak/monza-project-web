@if(session('status') || $errors->any())
    <div class="toast-stack" aria-live="polite" aria-atomic="false">
        @if(session('status'))
            <div class="toast toast--success" role="status" data-toast data-toast-duration="4500">
                <span class="toast-icon">{!! icon_svg('check') !!}</span>
                <div class="toast-body"><span>{{ session('status') }}</span></div>
                <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">{!! icon_svg('close') !!}</button>
            </div>
        @endif

        @if($errors->any())
            <div class="toast toast--error" role="alert" data-toast>
                <span class="toast-icon">{!! icon_svg('shield') !!}</span>
                <div class="toast-body">
                    <strong>Ada {{ $errors->count() }} hal yang perlu diperbaiki.</strong>
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" class="toast-close" data-toast-close aria-label="Tutup notifikasi">{!! icon_svg('close') !!}</button>
            </div>
        @endif
    </div>
@endif
