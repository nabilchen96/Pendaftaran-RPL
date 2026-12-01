<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | RPL Poltekbang Palembang</title>
    @php($workspace = auth()->check() && !request()->routeIs('rpl.home'))
    @if ($workspace)
        <link rel="stylesheet" href="{{ asset('frontend/vendors/mdi/css/materialdesignicons.min.css') }}">
    @endif
    <link rel="stylesheet" href="{{ asset('frontend/css/rpl.css') }}">
</head>
<body @if($workspace) class="workspace" @endif>
    @if ($workspace)
        <a class="skip-link" href="#main-content">Langsung ke konten</a>
        @include('rpl.sidebar')
        <div class="workspace-content">
            <header class="workspace-header">
                <div class="shell workspace-account">
                    <span>{{ auth()->user()->name }}</span>
                    <small>{{ auth()->user()->role }}</small>
                </div>
            </header>
    @else
        <header class="site-header">
            <div class="shell navigation">
                <a class="brand" href="{{ route('rpl.home') }}">
                    <img src="{{ asset('frontend/images/logo.png') }}" alt="" width="40" height="40">
                    <span>Poltekbang Palembang<small>Portal RPL</small></span>
                </a>
                <nav aria-label="Navigasi utama">
                    <a href="{{ route('rpl.home') }}#jadwal">Jadwal</a>
                    <a href="{{ route('rpl.home') }}#statistik">Statistik</a>
                    @auth
                        <a class="button" href="{{ route('rpl.dashboard') }}">Dasbor</a>
                    @else
                        <a href="{{ route('login') }}">Masuk</a>
                        <a class="button" href="{{ route('rpl.register') }}">Daftar</a>
                    @endauth
                </nav>
            </div>
        </header>
    @endif
    <main id="main-content" tabindex="-1">
        @if ($errors->any() || session('message'))
            <div class="shell feedback">
                @if ($errors->any())
                    <div class="notice error" role="alert">
                        <strong>Periksa kembali isian berikut.</strong>
                        <ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
                    </div>
                @endif
                @if (session('message'))<p class="notice" role="status">{{ session('message') }}</p>@endif
            </div>
        @endif
        @yield('content')
    </main>
    <footer class="site-footer"><div class="shell">Portal RPL · Politeknik Penerbangan Palembang</div></footer>
    @if ($workspace)
        </div>
        <script src="{{ asset('frontend/js/rpl-navigation.js') }}" defer></script>
    @endif
    @stack('scripts')
</body>
</html>
