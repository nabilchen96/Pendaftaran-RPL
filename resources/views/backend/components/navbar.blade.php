<nav class="sidebar sidebar-offcanvas shadow" id="sidebar">
    <ul class="nav">
        <li class="nav-item">
            <a class="nav-link" href="{{ url('dashboard') }}">
                <i class="icon-grid menu-icon"></i>
                <span class="menu-title" style="margin-top: 5px;">Dashboard</span>
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="{{ route('rpl.dashboard') }}">
                <i class="bi bi-mortarboard menu-icon" aria-hidden="true"></i>
                <span class="menu-title">Portal RPL</span>
            </a>
        </li>
        @if (Auth::user()->role == 'Admin')            
            <li class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#ui-basic" aria-expanded="false" aria-controls="ui-basic">
                    <i class="icon-layout menu-icon"></i>
                    <span class="menu-title" style="margin-top: 7px;">Master</span>
                    <i style="margin-top: 7px;" class="menu-arrow"></i>
                </a>
                <div class="collapse" id="ui-basic">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/user') }}">User</a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/tahun') }}">Tahun Akademik</a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/gelombang') }}">Tahap</a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/prodi') }}">Prodi</a>
                        </li>
                    </ul>
                </div>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="{{ url('jadwal') }}">
                    <i class="bi bi-calendar menu-icon"></i>
                    <span class="menu-title" style="margin-top: 7px;">Jadwal</span>
                </a>
            </li>
        @endif
        @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Panitia')            
            <li id="seleksi" class="nav-item">
                <a class="nav-link" data-toggle="collapse" href="#ui-seleksi" aria-expanded="false" aria-controls="ui-seleksi">
                    <i class="bi bi-file-earmark-text menu-icon"></i>
                    <span class="menu-title" style="margin-top: 7px;">Seleksi</span>
                    <i style="margin-top: 7px;" class="menu-arrow"></i>
                </a>
                <div class="collapse" id="ui-seleksi">
                    <ul class="nav flex-column sub-menu">
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/verifikasi-berkas') }}?p=&id_gelombang=0">Verifikasi Berkas</a>
                        </li>
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('/seleksi') }}">Data Seleksi</a>
                        </li>
                    </ul>
                </div>
            </li>
        @endif
        @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Panitia')  
        {{-- <li class="nav-item">
            <a class="nav-link" data-toggle="collapse" href="#ui-nilai" aria-expanded="false" aria-controls="ui-nilai">
                <i class="bi bi-123 menu-icon"></i>
                <span class="menu-title" style="margin-top: 7px;">Nilai</span>
                <i style="margin-top: 7px;" class="menu-arrow"></i>
            </a>
            <div class="collapse" id="ui-nilai">
                <ul class="nav flex-column sub-menu">
                    @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Panitia')                        
                        <li class="nav-item"> 
                            <a class="nav-link" href="{{ url('penilaian') }}">Input Nilai</a>
                        </li>
                    @endif
                    <li class="nav-item"> 
                        <a class="nav-link" href="{{ url('rekap-penilaian') }}">Rekap Nilai</a>
                    </li>
                </ul>
            </div>
        </li> --}}
        @endif
        <li class="nav-item">
            <a class="nav-link" href="{{ url('pembayaran') }}">
                <i class="bi bi-cash menu-icon"></i>
                <span class="menu-title" style="margin-top: 7px;">Pembayaran</span>
            </a>
        </li>
        @if (Auth::user()->role == 'Pendaftar')            
            <li class="nav-item">
                <a class="nav-link" href="{{ url('catar') }}">
                    <i class="bi bi-person-circle menu-icon"></i>
                    <span class="menu-title" style="margin-top: 7px;">Data Catar</span>
                </a>
            </li>  
            <li class="nav-item">
                <a class="nav-link" href="{{ url('kartu-peserta') }}/{{ Auth::id() }}">
                    <i class="bi bi-file-earmark-text menu-icon"></i>
                    <span class="menu-title" style="margin-top: 7px;">Kartu Peserta</span>
                </a>
            </li>
        @endif
    </ul>
</nav>
