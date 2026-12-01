@php
    $role = auth()->user()->role;
    $applicant = auth()->user()->isRplApplicant();
    $finance = $role === 'Keuangan';
    $administrator = auth()->user()->canAdministerRpl();
    $staffNavigation = $administrator || in_array($role, ['Admin', 'Panitia'], true);
    $paymentAccess = $administrator || in_array($role, ['Admin', 'Keuangan'], true);
    $formActive = request()->routeIs('rpl.edit');
    $workspaceActive = request()->routeIs('rpl.dashboard', 'rpl.review', 'rpl.assisted.dashboard', 'rpl.assisted.edit');
@endphp
<aside class="workspace-sidebar">
    <div class="sidebar-heading">
        <a class="sidebar-brand" href="{{ route('rpl.home') }}">
            <span class="sidebar-logo"><img src="{{ asset('frontend/images/logo.png') }}" alt="" width="32" height="32"></span>
            <span>Portal RPL<small>Poltekbang Palembang</small></span>
        </a>
        <button type="button" class="sidebar-toggle" aria-expanded="true" aria-controls="workspace-nav" hidden>Menu</button>
    </div>
    <div id="workspace-nav" class="sidebar-body">
        <nav aria-label="Menu portal RPL" class="sidebar-nav">
            @unless ($finance)
                <a href="{{ route('rpl.dashboard') }}" @if($workspaceActive) aria-current="page" @endif>
                    <span class="mdi mdi-view-dashboard-outline" aria-hidden="true"></span>
                    {{ $applicant ? 'Dasbor pemohon' : 'Kelola permohonan' }}
                </a>
            @endunless
            @if ($applicant)
                @if ($formActive || (isset($application) && ($application->status === 'revision' || ($application->status === 'draft' && \App\Models\RplApplication::registrationOpen()))))
                    <a href="{{ route('rpl.edit') }}" @if($formActive) aria-current="page" @endif>
                        <span class="mdi mdi-clipboard-text-outline" aria-hidden="true"></span>Formulir permohonan
                    </a>
                @endif
                <a href="{{ route('rpl.dashboard') }}#pembayaran">
                    <span class="mdi mdi-wallet-outline" aria-hidden="true"></span>Pembayaran saya
                </a>
            @endif
            @if ($administrator)
                <a href="{{ route('rpl.assisted.register') }}" @if(request()->routeIs('rpl.assisted.register')) aria-current="page" @endif>
                    <span class="mdi mdi-account-plus-outline" aria-hidden="true"></span>Buat akun pemohon
                </a>
            @endif
            @if ($staffNavigation)
                <a href="{{ route('rpl.schedule') }}" @if(request()->routeIs('rpl.schedule')) aria-current="page" @endif>
                    <span class="mdi mdi-calendar-month-outline" aria-hidden="true"></span>Kelola jadwal
                </a>
            @endif
            @if ($paymentAccess)
                <a href="{{ route('rpl.payments') }}" @if(request()->routeIs('rpl.payments', 'rpl.payment')) aria-current="page" @endif>
                    <span class="mdi mdi-wallet-outline" aria-hidden="true"></span>Kelola pembayaran
                </a>
            @endif
            @if (auth()->user()->canUseSipencatar())
                <a href="{{ url('/dashboard') }}">
                    <span class="mdi mdi-airplane" aria-hidden="true"></span>Sipencatar
                </a>
            @endif
            <a href="{{ route('rpl.calendar') }}" @if(request()->routeIs('rpl.calendar')) aria-current="page" @endif>
                <span class="mdi mdi-calendar-outline" aria-hidden="true"></span>Jadwal RPL
            </a>
        </nav>
        <form class="sidebar-logout" method="post" action="{{ route('rpl.logout') }}">
            @csrf
            <button><span class="mdi mdi-logout" aria-hidden="true"></span>Keluar</button>
        </form>
    </div>
</aside>
