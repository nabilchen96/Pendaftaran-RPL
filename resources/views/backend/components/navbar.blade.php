@php
    $role = auth()->user()->role;
    $isAdmin = $role === 'Admin';
    $isParticipant = $role === 'Pendaftar';
    $groups = [
        'Ringkasan' => [
            ['Dasbor', 'dashboard', 'icon-grid', ['dashboard']],
        ],
    ];

    if ($isAdmin) {
        $groups['Pengaturan'] = [
            ['Pengguna', 'user', 'icon-head', ['user']],
            ['Tahun Akademik', 'tahun', 'icon-book', ['tahun']],
            ['Gelombang', 'gelombang', 'icon-layers', ['gelombang']],
            ['Program Studi', 'prodi', 'icon-briefcase', ['prodi']],
        ];
    }

    $registration = [];
    if ($isAdmin) {
        $registration[] = ['Jadwal', 'jadwal', 'icon-clock', ['jadwal']];
    }
    if ($isAdmin || $role === 'Panitia') {
        $registration[] = ['Verifikasi Berkas', 'verifikasi-berkas?p=&id_gelombang=0', 'icon-clipboard', ['verifikasi-berkas', 'verifikasi-berkas/*', 'catar/kelengkapan/*']];
        $registration[] = ['Data Seleksi', 'seleksi', 'icon-check', ['seleksi']];
    }
    if ($isParticipant) {
        $registration[] = ['Kelengkapan Data', 'catar', 'icon-clipboard', ['catar', 'catar/kelengkapan/*']];
    }
    $registration[] = ['Pembayaran', 'pembayaran', 'icon-tag', ['pembayaran']];
    if ($isParticipant) {
        $registration[] = ['Kartu Peserta', 'kartu-peserta/' . auth()->id(), 'icon-file', ['kartu-peserta/*']];
    }
    $groups['Pendaftaran'] = $registration;
@endphp
<nav class="sidebar sidebar-offcanvas portal-sidebar" id="sidebar" aria-label="Menu aplikasi">
    <ul class="nav">
        @foreach ($groups as $heading => $items)
            <li class="portal-sidebar-group">{{ $heading }}</li>
            @foreach ($items as [$label, $path, $icon, $patterns])
                <li class="nav-item">
                    <a class="nav-link" href="{{ url($path) }}" aria-label="{{ $label }}"
                        @if (request()->is(...$patterns)) aria-current="page" @endif>
                        <i class="{{ $icon }} menu-icon" aria-hidden="true"></i>
                        <span class="menu-title">{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        @endforeach
    </ul>
</nav>
