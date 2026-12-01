@extends('frontend.auth.layout')
@section('title', 'Registrasi')

@section('form')
@php

    $is_buka = DB::table('jadwals as j')
        ->join('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
        ->where('ta.status', 'Aktif')
        ->where('ta.status_pendaftaran', 'Aktif')
        ->count();

@endphp
<h1 id="auth-title">Buat akun pendaftaran</h1>
@if ($is_buka == 0)
    <p class="auth-description">Pendaftaran saat ini belum dibuka. <a href="{{ url('/') }}#jadwal">Lihat jadwal pendaftaran</a>.</p>
@else
    <p class="auth-description">Lengkapi informasi akun dan pilih program studi serta gelombang pendaftaran.</p>
    <form id="formLogin" method="post" action="{{ url('registerProses') }}" data-success-url="{{ url('dashboard') }}">
        @csrf
        <p class="auth-error" role="alert" hidden></p>
        <div class="form-group first">
            <label for="email">Email</label>
            <input type="email" class="form-control" placeholder="nama@contoh.id" id="email"
                name="email" required>
        </div>
        <div class="form-group first">
            <label for="no_hp">Nomor HP/WhatsApp</label>
            <input type="number" class="form-control" placeholder="No HP/WA" id="no_hp" name="no_hp"
                required>
        </div>
        <div class="form-group">
            <label for="name">Nama Lengkap</label>
            <input type="text" name="name" class="form-control" id="name" autocomplete="name"
                required>
        </div>
        <div class="form-group">
            <label for="nik">NIK</label>
            <input type="number" name="nik" class="form-control" id="nik" placeholder="NIK"
                required>
        </div>
        <div class="form-group">
            <label for="tanggal_lahir">Tanggal Lahir</label>
            <input type="date" name="tanggal_lahir" class="form-control" id="tanggal_lahir"
                placeholder="Tanggal Lahir" required>
        </div>
        <div class="form-group last mb-3">
            <label for="password">Kata sandi (minimal 8 karakter)</label>
            <input type="password" class="form-control" name="password" autocomplete="new-password"
                id="password" required>
        </div>
        <div class="form-group last mb-3">
            <label for="password_confirmation">Ulangi kata sandi</label>
            <input type="password" class="form-control" name="password_confirmation"
                autocomplete="new-password" id="password_confirmation" required>
        </div>
        <div class="form-group">
            <label for="prodi_id">Prodi Pilihan</label>
            <select name="prodi_id" class="form-control" id="prodi_id" required>
                <?php    $data = DB::table('prodis')->where('status', 'Aktif')->get(); ?>

                @foreach ($data as $item)
                    <option value="{{ $item->id }}">{{ $item->nama_prodi }}</option>
                @endforeach

            </select>
        </div>
        <div class="form-group">
            <label for="gelombang_id">Tahap/Gelombang Pilihan</label>
            <select name="gelombang_id" class="form-control" id="gelombang_id" required>
                @php
                    $gelombang = DB::table('gelombangs')
                        ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                        ->select(
                            'gelombangs.*'
                        )
                        ->where('tahun_akademiks.status', 'Aktif')
                        ->where('gelombangs.status', 'Aktif')
                        ->get();
                @endphp

                @foreach ($gelombang as $i)
                    <option value="{{ $i->id }}">{{ $i->gelombang }}</option>
                @endforeach

            </select>
            <small>Anda dapat melihat jadwal tahap/gelombang pada link berikut <a
                    href="{{ url('/') }}#jadwal">Jadwal pendaftaran</a></small>
            <br><br>
        </div>
        <button type="submit" class="btn btn-primary auth-submit" data-busy-label="Memproses…">Daftar <span aria-hidden="true">→</span></button>

    </form>
@endif
<p class="auth-switch">Sudah punya akun? <a href="{{ url('login') }}">Masuk</a>.</p>
@endsection

@push('auth-script')
    <!-- Penghitung kunjungan portal -->
    <script type="text/javascript">
        var sc_project = 13085799;
        var sc_invisible = 1;
        var sc_security = "57296409";
    </script>
    <script type="text/javascript" src="https://www.statcounter.com/counter/counter.js" async></script>
    <noscript>
        <div class="statcounter">
            <a title="Web Analytics Made Easy - Statcounter" href="https://statcounter.com/" target="_blank">
                <img class="statcounter" src="https://c.statcounter.com/13085799/0/57296409/1/"
                    alt="Web Analytics Made Easy - Statcounter" referrerPolicy="no-referrer-when-downgrade">
            </a>
        </div>
    </noscript>
    <!-- End of Statcounter Code -->
@endpush
