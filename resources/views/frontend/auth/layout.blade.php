<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | Pendaftaran RPL Poltekbang Palembang</title>
    <link rel="stylesheet" href="{{ asset('login-form-02/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/portal-rpl.css') }}">
</head>
<body class="portal-auth">
    <main class="auth-layout">
        <aside class="auth-intro">
            <a class="auth-logo" href="{{ url('/') }}">
                <img src="{{ asset('frontend/images/logo.png') }}" width="40" height="40" alt="">
                <span>Pendaftaran RPL<small>Poltekbang Palembang</small></span>
            </a>
            <div class="auth-intro-content">
                <p>Rekognisi Pembelajaran Lampau</p>
                <h2>Lanjutkan studi dengan pengalaman Anda.</h2>
                <p>Ajukan pengakuan pendidikan dan pengalaman kerja untuk Program Sarjana Terapan Teknologi Rekayasa Bandar Udara.</p>
            </div>
            <a class="auth-home" href="{{ url('/') }}">← Kembali ke beranda</a>
        </aside>
        <section class="auth-workspace" aria-labelledby="auth-title">
            <div class="auth-form-panel">
                <a class="auth-mobile-brand" href="{{ url('/') }}">← Pendaftaran RPL</a>
                @yield('form')
            </div>
        </section>
    </main>
    <script src="{{ asset('frontend/js/rpl-auth.js') }}" defer></script>
    @stack('auth-script')
</body>
</html>
