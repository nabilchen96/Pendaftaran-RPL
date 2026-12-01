<!doctype html>
<html lang="id">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link href="login-form-02/https://fonts.googleapis.com/css?family=Roboto:300,400&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="login-form-02/fonts/icomoon/style.css">

    <link rel="stylesheet" href="login-form-02/css/owl.carousel.min.css">

    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="login-form-02/css/bootstrap.min.css">

    <!-- Style -->
    <link rel="stylesheet" href="login-form-02/css/style.css">
    <link rel="shortcut icon" href="https://poltekbangplg.ac.id/wp-content/uploads/2020/06/favicon.ico"
        type="image/x-icon" />
    <title>Daftar | Pendaftaran RPL Poltekbang Palembang</title>
    <style>
        .half .container>.row {
            height: unset !important;
        }

        .half {
            height: unset;
        }
    </style>
    <link rel="stylesheet" href="{{ asset('frontend/css/portal-rpl.css') }}">
</head>

<body class="portal-auth">

    <div class="d-lg-flex half">
        <div class="bg order-1 order-md-2" style="background-image: url('{{ asset('natural.png') }}');" aria-hidden="true"></div>
        <div class="contents order-2 order-md-1">

            @php

                $is_buka = DB::table('jadwals as j')
                    ->join('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                    ->where('ta.status', 'Aktif')
                    ->where('ta.status_pendaftaran', 'Aktif')
                    ->count();

            @endphp

            <div class="container">
                <div class="row align-items-center justify-content-center">
                    @if ($is_buka == 0)
                        <div class="col-md-8 portal-auth-card">
                            <a class="portal-auth-return" href="{{ url('/') }}">← Beranda</a>
                            <p class="portal-auth-brand">Pendaftaran RPL · Poltekbang Palembang</p>
                            <h1>Buat akun pendaftaran</h1>
                            <p>Pendaftaran saat ini belum dibuka. <a href="{{ url('/') }}#jadwal">Lihat jadwal pendaftaran</a>.</p>
                            <p class="mb-0">Sudah punya akun? <a href="{{ url('login') }}">Masuk</a>.</p>
                        </div>
                    @else
                        <div class="col-md-8 portal-auth-card">
                            <a class="portal-auth-return" href="{{ url('/') }}">← Beranda</a>
                            <p class="portal-auth-brand">Pendaftaran RPL · Poltekbang Palembang</p>
                            <h1>Buat akun pendaftaran</h1>
                            <br>
                            <form id="formLogin">
                                <div class="form-group first">
                                    <label for="email">Email</label>
                                    <input type="email" class="form-control" placeholder="your-email@gmail.com" id="email"
                                        name="email" required>
                                </div>
                                <div class="form-group first">
                                    <label for="no_hp">Nomor HP/WhatsApp</label>
                                    <input type="number" class="form-control" placeholder="No HP/WA" id="no_hp" name="no_hp"
                                        required>
                                </div>
                                <div class="form-group">
                                    <label for="name">Nama Lengkap</label>
                                    <input type="text" name="name" class="form-control" id="name" placeholder="Name"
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
                                <div class="d-grid">
                                    <button type="submit" id="btnLogin" class="btn btn-primary btn-lg btn-block">Daftar</button>

                                    <button style="display: none; background: #0d6efd;" id="btnLoginLoading"
                                        class="btn btn-info btn-moodle text-white btn-lg btn-block" type="button" disabled>
                                        <span class="spinner-border spinner-border-sm" role="status"
                                            aria-hidden="true"></span>
                                        Tunggu Sebentar ....
                                    </button>
                                </div>
                                <br>
                                Sudah Punya Akun? <a href="{{ url('login') }}" class="text-primary">Masuk</a>
                                <br><br>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>


    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/axios/0.21.1/axios.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.15.7/dist/sweetalert2.all.min.js"></script>
    <!-- Default Statcounter code for Sipencatar https://sipencatar.poltekbangplg.ac.id -->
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
    <script>
        formLogin.onsubmit = (e) => {

            e.preventDefault();

            const formData = new FormData(formLogin);
            document.getElementById(`btnLogin`).style.display = "none";
            document.getElementById(`btnLoginLoading`).style.display = "block";

            Swal.fire({
                icon: 'info',
                title: 'Tunggu Sebentar, pendaftaran anda sedang disiapkan ...',
                showConfirmButton: false,
                allowOutsideClick: false,
                // text: res.data.respon
            })

            axios({
                method: 'post',
                url: '/registerProses',
                data: formData,
            })
                .then(function (res) {
                    //handle success
                    if (res.data.responCode == 1) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil Mendaftar',
                            timer: 1000,
                            showConfirmButton: false,
                            // text: res.data.respon
                        })

                        setTimeout(() => {
                            window.location.href = '/dashboard';
                        }, 1000);

                    } else {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Ada kesalahan',
                            text: `${res.data.respon}`,
                        })
                    }
                })
                .catch(function (res) {
                    //handle error
                    console.log(res);
                }).then(function () {
                    // always executed              
                    document.getElementById(`btnLogin`).style.display = "block";
                    document.getElementById(`btnLoginLoading`).style.display = "none";

                });

        }
    </script>

</body>

</html>