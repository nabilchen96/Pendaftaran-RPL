@php
    $role = auth()->user()->role;
    $applicant = $role === 'Pemohon RPL';
    $finance = $role === 'Keuangan';
    $staffNavigation = in_array($role, ['Admin', 'Panitia'], true);
    $paymentAccess = in_array($role, ['Admin', 'Keuangan'], true);
    $formActive = request()->routeIs('rpl.edit');
    $workspaceActive = request()->routeIs('rpl.dashboard', 'rpl.review');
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
            <a href="{{ route('rpl.home') }}#jadwal">
                <span class="mdi mdi-calendar-outline" aria-hidden="true"></span>Jadwal publik
            </a>
            <a href="{{ route('rpl.home') }}#statistik">
                <span class="mdi mdi-chart-bar" aria-hidden="true"></span>Statistik publik
            </a>
        </nav>
        @if ($formActive)
            <nav class="sidebar-nav form-navigation" aria-label="Bagian formulir">
                <p>Bagian formulir</p>
                <a href="#identitas">Identitas pemohon</a>
                <a href="#pendidikan">Pendidikan dan pengalaman</a>
                <a href="#mata-kuliah">Mata kuliah dan evaluasi diri</a>
                <a href="#dokumen">Dokumen pendukung</a>
                <a href="#pengiriman">Pernyataan dan pengiriman</a>
            </nav>
        @endif
        <form class="sidebar-logout" method="post" action="{{ route('rpl.logout') }}">
            @csrf
            <button><span class="mdi mdi-logout" aria-hidden="true"></span>Keluar</button>
        </form>
    </div>
</aside>
