<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sipencatar Politeknik Penerbangan Palembang</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/css/owl.carousel.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/css/owl.theme.default.css') }} ">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/aos/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.10.24/css/dataTables.bootstrap4.min.css">
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link rel="shortcut icon" href="https://poltekbangplg.ac.id/wp-content/uploads/2020/06/favicon.ico"
        type="image/x-icon" />
    @stack('style')
    <style>
        .contact-us .contact-us-bgimage {
            padding: 20px !important;
            border-radius: 15px;
        }

        .card.card-body {
            padding: 0;
        }

        .features-overview .content-header {
            padding: 0;
        }

        .navbar {
            padding: 18px 0;
        }

        .font-weight-semibold {
            padding-top: 50px;
        }

        .img-proporsional {
            float: center;
            width: 100%;
            height: 200px;
            object-fit: cover;
            transition: all 0.3s ease;
        }

        .img-proporsional:hover,
        .img-proporsional:focus {
            transform: scale(1.1);
        }

        @media only screen and (max-width: 800px) {
            .card .card-body {
                padding: 0 0 43px 0;
            }

            .sika-map {
                margin-bottom: 30px;
            }

            .sika-map iframe {
                height: 320px;
            }

            .sika-description h1 {
                font-size: 25px;
            }

            .web-title {
                display: none;
            }

            .btn-contact-us {
                margin-left: 0 !important;
            }

            .close-icon {
                margin-right: 20px;
            }

            .kuesioner img {
                display: none;
            }

            .card-kuesioner {
                margin: 20px;
            }

            .detail-news-image {
                height: 250px !important;
            }

            /* .icon-image{
        height: 30%;
      } */
        }
    </style>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        .nav-x {
            display: inline-block;
            overflow: auto;
            overflow-y: hidden;
            max-width: 100%;
            /* margin: 0 0 1em; */
            white-space: nowrap;
        }

        .nav-x li {
            display: inline-block;
            vertical-align: top;
        }

        .nav-x:hover> ::-webkit-scrollbar-thumb {
            visibility: visible;
        }

        ::-webkit-scrollbar {
            width: 0.5rem;
        }
    </style>
</head>

<body id="body" data-spy="scroll" data-target=".navbar" data-offset="100">
    <header id="header-section">
        <nav class="navbar navbar-expand-lg pl-3 pl-sm-0" style="background-color: #d3d8e2;" id="navbar">
            <div class="container" data-aos="fade-down">
                <div class="navbar-brand-wrapper d-flex w-100">
                    <img class="icon-image d-none d-lg-block d-md-block" src="{{ asset('frontend/images/logo.png') }}"
                        style="margin-top: -5px; width: 13%;" alt="">
                    <img class="icon-image d-lg-none d-md-none" src="{{ asset('frontend/images/logo.png') }}"
                        style="margin-top: -5px; width: 25%;" alt="">
                    <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Toggle navigation">
                        <span class="mdi mdi-menu navbar-toggler-icon"></span>
                    </button>
                </div>
                <div class="collapse navbar-collapse navbar-menu-wrapper" id="navbarSupportedContent">
                    <ul class="navbar-nav align-items-lg-center align-items-start ml-auto right">
                        <li class="d-flex align-items-center justify-content-between pl-4 pl-lg-0">
                            <div class="navbar-collapse-logo">
                                {{-- <img src="{{ asset('frontend/images/Group2.svg') }}" alt=""> --}}
                                <img src="{{ asset('frontend/images/logo.png') }}" style="width: 50%;" alt="">
                            </div>
                            <button class="navbar-toggler close-button" type="button" data-toggle="collapse"
                                data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                                aria-expanded="false" aria-label="Toggle navigation">
                                <span class="close-icon toggle-icon mdi mdi-close navbar-toggler-icon pl-5"></span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (Request::is('/')) active @endif"
                                href="{{ url('/') }}"></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#jadwal"></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (Request::is('/')) active @endif"
                                href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('rpl.home') }}">Pendaftaran RPL</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#jadwal">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#statistik">Statistik</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#berita">Informasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#faq">FAQ</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('register') }}">Register</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <div class="banner" style="background: #d3d8e2;">
        <div class="container">
            <div class="row">
                <div class="col-lg-6 mb-5">
                    <h2 class="font-weight-semibold text-left mb-2 mt-4" data-aos="zoom-in" data-aos-delay="100">
                        Sipencatar Mandiri Poltekbang Palembang
                        <!-- Portal Taruna Poltekbang Palembang -->
                    </h2>

                    <p class="text-left mb-5">
                        Aplikasi Pendaftaran Online Seleksi Penerimaan <br> Calon Taruna Baru Politeknik
                        Penerbangan Palembang
                    </p>
                    <div class="d-flex justify-content-start">
                        <a href="{{ url('login') }}" class="btn btn-primary mr-3">
                            <span class="mdi mdi-lock"></span> Login</a>

                        <a href="{{ url('register') }}" class="btn btn-warning">
                            <span class="mdi mdi-lock"></span> Register</a>
                    </div>
                    <a class="btn btn-primary d-lg-none mt-2" href="{{ route('rpl.home') }}">Pendaftaran RPL</a>
                    <div class="d-flex justify-content-start mt-2">
                        <a href="https://drive.google.com/drive/folders/1kaE2AfC-i7nvJ0nBPQwU5Ollgnz1YP2A?usp=sharing"
                            class="btn btn-info">
                            <span class="mdi mdi-download"></span> Download Form DRH DLL</a>
                    </div>

                </div>
                <div class="col-lg-6">
                    <iframe width="100%" height="350" src="https://www.youtube.com/embed/aoFsFrABBZg"
                        title="VIDEO PROFIL POLITEKNIK PENERBANGAN PALEMBANG" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
            <br><br>
        </div>
    </div>
    <!-- <div id="video"></div>
    <div class="content-wrapper mt-2 mb-4">
        <div class="container">
            <section class="features-overview" id="features-section">
                <div class="content-header">
                    <h2>📺 Video</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Saksikan Video Menarik <br> Politeknik Penerbangan Palembang
                    </h6>
                </div>
                <ul class="nav-x nav-lt-tab-x" style="padding-left: 0px; border: 0;" role="tablist">
                    <li class="nav-item-x" style="margin-right: 13px;">
                        <iframe style="
                        background-image: linear-gradient(360deg, black, transparent), url('${e.jetpack_featured_media_url}'); 
                        background-position: center;
                        background-size: cover;
                        width: 360px; 
                        min-height: 200px;
                        border-radius: 10px; 
                        border: none;" src="https://www.youtube.com/embed/ILT7Pm54f7U"
                            title="VIDEO PROFIL POLITEKNIK PENERBANGAN PALEMBANG" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </li>
                    <li class="nav-item-x" style="margin-right: 13px;">
                        <iframe style="
                        background-image: linear-gradient(360deg, black, transparent), url('${e.jetpack_featured_media_url}'); 
                        background-position: center;
                        background-size: cover;
                        width: 360px; 
                        min-height: 200px;
                        border-radius: 10px; 
                        border: none;" src="https://www.youtube.com/embed/ILT7Pm54f7U"
                            title="VIDEO PROFIL POLITEKNIK PENERBANGAN PALEMBANG" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </li>
                    <li class="nav-item-x" style="margin-right: 13px;">
                        <iframe style="
                        background-image: linear-gradient(360deg, black, transparent), url('${e.jetpack_featured_media_url}'); 
                        background-position: center;
                        background-size: cover;
                        width: 360px; 
                        min-height: 200px;
                        border-radius: 10px; 
                        border: none;" src="https://www.youtube.com/embed/ILT7Pm54f7U"
                            title="VIDEO PROFIL POLITEKNIK PENERBANGAN PALEMBANG" frameborder="0"
                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                            referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                    </li>
                </ul>
            </section>
        </div>
    </div> -->

    <div id="statistik"></div>
    <div class="content-wrapper">
        <div class="container">
            <img width="100%" src="{{ asset('tahapan.jpeg') }}" alt="">
        </div>
    </div>

    <div id="statistik"></div>
    <div class="content-wrapper">
        <div class="container">
            <section class="features-overview" id="features-section">

                <div class="content-header">
                    <h2>🚀 Statistik</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Statistik Pendaftar <br> Politeknik Penerbangan Palembang
                    </h6>
                </div>
            </section>
            <div class="row">
                <div class="col-lg-12 mb-4">
                    <div class="card">
                        <div class="card-body">
                            <div id="prodiPilihan"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div id="jadwal"></div>
    <div class="content-wrapper">
        <div class="container">
            <section class="features-overview" id="features-section">
                <div class="content-header">
                    <h2>⌛ Jadwal</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Jadwal Sipencatar Mandiri <br> Politeknik Penerbangan Palembang
                    </h6>
                </div>

                <ul class="nav nav-tabs d-flex justify-content-center" id="myTab" role="tablist">
                    @php
                        $gelombang = DB::table('gelombangs')
                            ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                            ->select('gelombangs.*')
                            ->where('tahun_akademiks.status', 'Aktif')
                            ->where('gelombangs.status', 'Aktif')
                            ->get();
                    @endphp
                    @foreach ($gelombang as $k => $i)
                        <li class="nav-item" role="presentation">
                            <a href="?id_gelombang={{ $i->id }}#jadwal"
                                class="nav-link 
                                        @if (Request('id_gelombang')) {{ Request('id_gelombang') == $i->id ? 'bg-info text-white' : '' }}
                                        @elseif($k == 0)
                                            bg-info text-white @endif
                                        ">
                                Jadwal {{ $i->gelombang }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <br><br>
                <div class="d-md-flex">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped mt-4 table-bordered" width="100%">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white">Jadwal</th>
                                    <th class="bg-dark text-white">Mulai</th>
                                    <th class="bg-dark text-white">Selesai</th>
                                    <th class="bg-dark text-white">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @php

                                    $jadwal = DB::table('jadwals as j')
                                        ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                                        ->leftjoin('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
                                        ->where('g.status', 'Aktif')
                                        ->where('ta.status', 'Aktif');

                                    if (Request('id_gelombang')) {
                                        $jadwal = $jadwal->where('gelombang_id', Request('id_gelombang'))->get();
                                    } else {
                                        $jadwal = $jadwal
                                            ->where('gelombang_id', @$jadwal->get()[0]->gelombang_id)
                                            ->get();
                                    }

                                @endphp
                                @foreach ($jadwal as $item)
                                    <tr>
                                        <td width="30%">
                                            {{ $item->jadwal }}
                                        </td>
                                        <td width="15%">{{ date('d-m-Y', strtotime($item->tanggal_mulai)) }}</td>
                                        <td width="15%">{{ date('d-m-Y', strtotime($item->tanggal_selesai)) }}</td>
                                        <td style="white-space: pre-line;">
                                            {{ $item->keterangan }} <br><br>

                                            @if ($item->biaya > 0)
                                                <b>Biaya</b><br>
                                                Rp {{ number_format($item->biaya, 2, ',', '.') }}
                                            @endif
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div class="content-wrapper">
        <div class="container">
            <section class="features-overview" id="features-section">
                <div class="content-header">
                    <h2>📢 Informasi</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Berita dan Informasi Lainnya dari Website Resmi
                        <br>Politeknik Penerbangan Palembang
                    </h6>
                </div>
                <div class="d-md-flex">
                    <div id="berita" class="row">

                    </div>
                    <div style="margin-top: 20px; border-radius: 15px;">
                    </div>
                </div>
                <div class="d-md-flex">
                    <div id="artikel" class="row">

                    </div>
                    <div style="margin-top: 20px; border-radius: 15px;">
                    </div>
                </div>
            </section>
        </div>
    </div>

    <div id="faq"></div>
    <div class="container mb-5">
        <div class="text-center">
            <h2>🙋‍♂️ FAQ</h2>
            <h6 class="section-subtitle text-muted mb-4">
                Frequently Asked Question
                <br>Sipencatar Mandiri Poltekbang Palembang
            </h6>
        </div>
        <div class="accordion" id="accordionExample">
            <div class="card">
                <div class="card-header" id="headingOne">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left" type="button"
                            data-toggle="collapse" data-target="#collapseOne" aria-expanded="true"
                            aria-controls="collapseOne">
                            <span>Bagaimanakah cara mendaftar SIPENCATAR Mandiri Poltekbang Palembang?</span>
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseOne" class="collapse" aria-labelledby="headingOne" data-parent="#accordionExample">
                    <div class="card-body">
                        <ul>
                            <li>Daftar melalui <a href="https://sipencatar.poltekbangplg.ac.id/register"
                                    class="text-danger">https://sipencatar.poltekbangplg.ac.id/register</a></li>
                            <li>Isi data seperti email, No HP. Nama Lengkap, NIK, Tanggal lahir, Password, Prodi, dan
                                Gelombang</li>
                            <li>
                                Setelah pendaftaran berhasil, anda akan diarahkan ke halaman home/dashboard. Dan anda
                                akan mendapatkan nomor VA untuk melakukan pembayaran pendaftaran. VA akan aktif paling
                                cepat 5 menit.
                            </li>
                            <li>
                                Setelah anda melakukan pembayaran. Pembayaran otomatis dikonfirmasi 1x24 jam. Kemudian
                                anda bisa mengisi kelengkapan
                                data lainnya.
                            </li>
                            <li>
                                Informasi tes lanjutkan dan pembayaran lainnya akan diinformasikan melalui dashboard
                                masing-masing peserta dan juga akan diinformasikan melalui website Poltekbang Palembang
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwo">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseTwo" aria-expanded="false"
                            aria-controls="collapseTwo">
                            Dimana alamat website resmi Sipencar Mandiri Poltekbang Palembang?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseTwo" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionExample">
                    <div class="card-body">
                        Website resmi Sipencatar Poltekbang Palembang hanya di <a
                            href="https://sipencatar.poltekbangplg.ac.id"
                            class="text-danger">https://sipencatar.poltekbangplg.ac.id</a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingThree">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseThree" aria-expanded="false"
                            aria-controls="collapseThree">
                            Bagaimana urutan tahap seleksi?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseThree" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Tahapan seleksi dapat dilihat pada link : <a
                            href="https://sipencatar.poltekbangplg.ac.id/#jadwal"
                            class="text-danger">https://sipencatar.poltekbangplg.ac.id/#jadwal</a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingFour">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseFour" aria-expanded="false"
                            aria-controls="collapseThree">
                            Apabila gugur apakah biaya yang dikeluarkan bisa dikembalikan ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseFour" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Biaya pendaftaran tidak akan dikembalikan jika gugur, dan peserta hanya akan membayar uang tes
                        saat pendaftar sudah dinyatakan lulus
                        dari semua tahapan tes. Jadwal dan tahap dapat dilihat di <a
                            href="https://sipencatar.poltekbangplg.ac.id/#jadwal">https://sipencatar.poltekbangplg.ac.id/#jadwal</a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingFive">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseFive" aria-expanded="false"
                            aria-controls="collapseThree">
                            Dimana lokasi pelaksanaan kegiatan pada setiap tahapan SIPENCATAR Mandiri Poltekbang
                            Palembang?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseFive" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Tes SIPENCATAR Mandiri Poltekbang Palembang dilaksanakan sesuai pengumuman yang dipublish di
                        website atau sosial media resmi Poltekbang Palembang
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingSix">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseSix" aria-expanded="false"
                            aria-controls="collapseThree">
                            Apakah lulusan Sekolah Menengah Kejuruan (SMK) dapat mendaftar SIPENCATAR ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseSix" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Untuk lulusan SMK dapat mendaftar sesuai persyaratan pada masing-masing program studi.
                        Persyaratan dapat dilihat melalui pengumuman yang dipublish di
                        website atau sosial media resmi Poltekbang Palembang
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingSeven">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseSeven" aria-expanded="false"
                            aria-controls="collapseThree">
                            Apakah ada batasan tinggi badan dalam pendaftaran SIPENCATAR ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseSeven" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Persyaratan tinggi badan sesuai dengan program studi yang dipilih.
                        Persyaratan dapat dilihat melalui pengumuman yang dipublish di
                        website atau sosial media resmi Poltekbang Palembang
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingzzzz">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapsezzzz" aria-expanded="false"
                            aria-controls="collapseThree">
                            Apakah ada ketentuan foto dan dokumen yang di upload (unggah) pada pengisian formulir
                            SIPENCATAR Online?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapsezzzz" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        <ul>
                            <li>Format pengisian foto harus jpg, atau png dengan maksimal 1024kb</li>
                            <li>Format pengisian dokumen harus pdf dengan maksimal 1024kb</li>
                        </ul>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingoooo">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseoooo" aria-expanded="false"
                            aria-controls="collapseThree">
                            Bagaimana jika belum memiliki KTP ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseoooo" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Peserta yang belum berusia 17 tahun mengupload kartu identitas lain yaitu kartu keluarga (KK)
                        atau kartu identitas anak (KIP)
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingEight">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseEight" aria-expanded="false"
                            aria-controls="collapseThree">
                            Bagaimana Jika STTB/Ijazah belum keluar?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseEight" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Bagi calon peserta yang belum dinyatakan lulus atau masih duduk di kelas 12 (dua belas) dapat
                        menggunakan rapor SMA/SMK/MA
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingNine">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseNine" aria-expanded="false"
                            aria-controls="collapseThree">
                            Kapan mencetak kartu peserta ujian ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseNine" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Untuk pencetakan kartu peserta ujian SKD dapat dilakukan setelah membayar biaya pendaftaran dan
                        telah mengisi semua data yang dibutuhkan.
                        Kartu ujian dibawa sewatu mengikuti tes
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTen">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseTen" aria-expanded="false"
                            aria-controls="collapseThree">
                            Daerah mana sajakah yang bisa mendaftar SIPENCATAR Mandiri Poltekbang Palembang ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseTen" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Untuk pendaftaran SIPENCATAR Mandiri Poltekbang Palembang dapat dilakukan di seluruh daerah
                        tanpa dibatasi domisili
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingEleven">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseEleven"
                            aria-expanded="false" aria-controls="collapseThree">
                            Apakah jumlah pendaftar online dibatasi?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseEleven" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Jumlah pendaftar online tidak dibatasi
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwelve">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseTwelve"
                            aria-expanded="false" aria-controls="collapseThree">
                            Berapa Lama Waktu Untuk Validasi dan Verifikasi Pembayaran ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseTwelve" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Verfikasi pembayaran dikonfirmasi minimal 1 x 24 jam.
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwelvezz">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseTwelvezz"
                            aria-expanded="false" aria-controls="collapseThree">
                            Bagaimana jika nomor VA tidak ditemukan ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseTwelvezz" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Anda dapat melaporkannya ke whatsapp resmi Poltekbang Palembang untuk meminta nomor VA
                        digenerate ulang
                        <a
                            href="https://web.whatsapp.com/send?phone=8117898081&text=Hi%20Admin%20Poltekbang%20Palembang!,%20ada%20hal%20yang%20ingin%20saya%20tanyakan/disampaikan,%20Terima%20Kasih">
                            08117898081
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="headingTwelvex">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapseTwelvex"
                            aria-expanded="false" aria-controls="collapseThree">
                            Dimana saya bisa bertanya tentang kendala pembayaran ?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapseTwelvex" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Anda dapat bertanya melalui Whatsapp resmi Poltekbang Palembang
                        <a
                            href="https://web.whatsapp.com/send?phone=8117898081&text=Hi%20Admin%20Poltekbang%20Palembang!,%20ada%20hal%20yang%20ingin%20saya%20tanyakan/disampaikan,%20Terima%20Kasih">
                            08117898081
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="heading12">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapse12" aria-expanded="false"
                            aria-controls="collapseThree">
                            Dimana saya bisa bertanya lebih lanjut tentang SIPENCATAR Mandiri Poltekbang Palembang
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapse12" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Anda dapat bertanya melalui Whatsapp resmi Poltekbang Palembang
                        <a
                            href="https://web.whatsapp.com/send?phone=8117898081&text=Hi%20Admin%20Poltekbang%20Palembang!,%20ada%20hal%20yang%20ingin%20saya%20tanyakan/disampaikan,%20Terima%20Kasih">
                            08117898081
                        </a>
                    </div>
                </div>
            </div>
            <div class="card">
                <div class="card-header" id="heading13">
                    <h2 class="mb-0">
                        <button class="d-flex justify-content-between btn btn-link btn-block text-left collapsed"
                            type="button" data-toggle="collapse" data-target="#collapse13" aria-expanded="false"
                            aria-controls="collapseThree">
                            Bagaimana cara melakukan pembayaran melalui nomor VA?
                            <i class="bi bi-caret-down-fill"></i>
                        </button>
                    </h2>
                </div>
                <div id="collapse13" class="collapse" aria-labelledby="headingThree"
                    data-parent="#accordionExample">
                    <div class="card-body">
                        Anda dapat melihat tata cara pembayaran VA melalui link <a class="text-danger"
                            href="{{ asset('tata_cara_va.pdf') }}">Tata Cara Pembayaran</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <iframe class="embed-responsive"
        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15938.708954153537!2d104.6991992!3d-2.9089414!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x5e411b86b9a1b4e9!2sPoliteknik%20Penerbangan%20Palembang!5e0!3m2!1sid!2sid!4v1613966893900!5m2!1sid!2sid"
        height="420" title="poltekbangplg" style="border:0" allowfullscreen></iframe>

    <div class="container">
        <section class="contact-details" id="contact-details-section">
            <div class="row text-center text-md-left mt-5">
                <div class="col-12 col-md-6 col-lg-3 grid-margin">
                    <img src="{{ asset('frontend/images/logo.png') }}" width="30%" alt=""
                        class="pb-2">
                    <div class="pt-2">
                        <p class="text-muted m-0">Jl. Adi Sucipto No.3012, Sukodadi, Kec. Sukarami, Palembang, Sumatera
                            Selatan, 30961</p>
                        <p class="text-muted m-0">Email: info@poltekbangplg.ac.id</p>
                        <p class="text-muted m-0">Telpon: 0711-410930</p>
                        <p class="text-muted m-0">Fax: 0711-420385</p>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 grid-margin">
                    <h5 class="pb-2">Sosial Media</h5>
                    <div class="d-flex justify-content-center justify-content-md-start">
                        <a target="_blank" href="https://www.facebook.com/poltekbangplg/"><span
                                class="mdi mdi-facebook"></span></a>
                        <a target="_blank" href="https://twitter.com"><span class="mdi mdi-twitter"></span></a>
                        <a target="_blank" href="https://www.instagram.com/poltekbangplg/"><span
                                class="mdi mdi-instagram"></span></a>
                        <a target="_blank" href="https://www.youtube.com/channel/UC_AW0-niVg52RtQB5NeG34g"><span
                                class="mdi mdi-youtube-play"></span></a>
                    </div>
                </div>
                <div class="col-12 col-md-6 col-lg-3 grid-margin">
                    <h5 class="pb-2">Akses Akademik</h5>
                    <a target="_blank" href="https://siakad.poltekbangplg.ac.id">
                        <p class="m-0 pt-1 pb-2">Sistem Informasi Akademik</p>
                    </a>
                    <a target="_blank" href="https://feedeer.poltekbangplg.ac.id:8082">
                        <p class="m-0 pt-1 pb-2">Feeder Dikti</p>
                    </a>
                    <a target="_blank" href="http://sister.poltekbangplg.ac.id/auth/login">
                        <p class="m-0 pt-1 pb-2">Sister Dikti</p>
                    </a>
                    <a target="_blank" href="https://e-learning.poltekbangplg.ac.id/">
                        <p class="m-0 pt-1 pb-2">Learning Management System</p>
                    </a>
                    <a target="_blank" href="https://library.poltekbangplg.ac.id/">
                        <p class="m-0 pt-1">Library Management System</p>
                    </a>
                </div>
                <div class="col-12 col-md-6 col-lg-3 grid-margin">
                    <h5 class="pb-2">Akses Aplikasi Lain</h5>
                    <a target="_blank" href="https://sik.dephub.go.id/">
                        <p class="m-0 pt-1 pb-2">Sistem Informasi Kepegawaian</p>
                    </a>
                    <a target="_blank" href="https://esurat.dephub.go.id/site/login">
                        <p class="m-0 pt-1 pb-2">E-persuratan</p>
                    </a>
                    <a target="_blank" href="https://skemaraja.dephub.go.id/">
                        <p class="m-0 pt-1 pb-2">Skemaraja</p>
                    </a>
                    <a target="_blank" href="https://marketing.poltekbangplg.ac.id">
                        <p class="m-0 pt-1 pb-2">E-marketing</p>
                    </a>
                    <a target="_blank" href="https://e-spm.poltekbangplg.ac.id/">
                        <p class="m-0 pt-1">Sistem Penjamin Mutu Internal</p>
                    </a>
                </div>
            </div>
        </section>
        <footer class="border-top">
            <p class="text-center text-muted pt-4">Copyright © <?php echo date('Y'); ?> BAAK Politeknik Penerbangan
                Palembang.
                Developed by<a target="_blank" href="https://www.mustechs.com/" class="px-1">Mustechs</a>All rights
                reserved.</p>
        </footer>
    </div>

    <script src="{{ asset('frontend/vendors/jquery/jquery.min.js') }}"></script>
    {{--
    <script src="{{ asset('frontend/vendors/bootstrap/bootstrap.min.js') }}"></script> --}}
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"
        integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-Piv4xVNRyMGpqkS2by6br4gNJ7DXjqk09RmUpJ8jgGtD7zP9yug3goQfGII0yAns" crossorigin="anonymous">
    </script>
    <script src="{{ asset('frontend/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>
    {{--
    <script src="{{ asset('frontend/vendors/aos/js/aos.js') }}"></script> --}}
    <script src="{{ asset('frontend/js/landingpage.js') }}"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.10.24/js/dataTables.bootstrap4.min.js "></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="{{ asset('js/highcharts/highcharts.js') }}"></script>
    <script src="https://unpkg.com/axios@0.27.2/dist/axios.min.js"></script>
    <script>
        AOS.init();

        $("#myTable").DataTable({
            "ordering": false,
        })
    </script>
    <script>
        var seriesData = [];
        var categories = [];
        axios.get('/statistik-pendaftar-tahunan').then(function(res) {
            res.data.forEach(function(item) {
                if (!categories.includes(item.created_year)) {
                    categories.push(item.created_year);
                }
                if (!seriesData[item.nama_prodi]) {
                    seriesData[item.nama_prodi] = {};
                }
                seriesData[item.nama_prodi][item.created_year] = item.total_pendaftar;
            });

            // Mengurutkan kategori tahun
            categories.sort();

            // Membuat series data untuk Highcharts
            var series = [];
            for (var prodi in seriesData) {
                var data = [];
                for (var i = 0; i < categories.length; i++) {
                    var year = categories[i];
                    data.push(seriesData[prodi][year] || 0);
                }
                series.push({
                    name: prodi,
                    data: data
                });
            }

            // Membuat grafik dengan Highcharts
            Highcharts.chart('prodiPilihan', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Perbandingan Pendaftar Tahunan'
                },
                subtitle: {
                    text: 'Politeknik Penerbangan Palembang'
                },
                xAxis: {
                    categories: categories.map(String) // Menggunakan kategori tahun yang dinamis
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: 'Total Pendaftar'
                    },
                    stackLabels: {
                        enabled: true
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                    pointFormat: '<tr><td style="color:{series.color};padding:0">{series.name}: </td>' +
                        '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
                    footerFormat: '</table>',
                    shared: true,
                    useHTML: true
                },
                plotOptions: {
                    column: {
                        stacking: 'normal',

                    }
                },
                series: series
            });
        })
    </script>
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
        axios.get('https://poltekbangplg.ac.id/wp-json/wp/v2/posts?categories=9').then(function(res) {

            console.log(res.data);

            let postData = ''
            let stop = false

            res.data.forEach((e, i) => {

                if (i === 3) {
                    stop = true;
                }
                if (stop || e.categories[0] === 216) {
                    return;
                }

                postData +=

                    `
                    <div class="col-lg-4">
                        <a href="${e.link}" target="_blank">
                        <div>
                            <div class="card">
                                <div class="card-body">
                                    <img src="${e.rttpg_featured_image_url.full[0]}" width="100%"
                                        alt="" class="img-fluid mb-3 img-proporsional"
                                        style="border-radius: 15px;">
                                    <h5 class="card-title">${e.title.rendered}</h5>
                                    
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    `
            });


            document.querySelector('#berita').innerHTML = postData
        })
        axios.get('https://poltekbangplg.ac.id/wp-json/wp/v2/posts?categories=25').then(function(res) {

            console.log(res.data);

            let postData = ''
            let stop = false

            res.data.forEach((e, i) => {

                if (i === 3) {
                    stop = true;
                }
                if (stop || e.categories[0] === 216) {
                    return;
                }

                postData +=

                    `
                    <div class="col-lg-4">
                        <a href="${e.link}" target="_blank">
                        <div>
                            <div class="card">
                                <div class="card-body">
                                    <img src="${e.rttpg_featured_image_url.full[0]}" width="100%"
                                        alt="" class="img-fluid mb-3 img-proporsional"
                                        style="border-radius: 15px;">
                                    <h5 class="card-title">${e.title.rendered}</h5>
                                    
                                </div>
                            </div>
                        </div>
                        </a>
                    </div>
                    `
            });


            document.querySelector('#artikel').innerHTML = postData
        })
    </script>
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=AW-870932547"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());
        gtag('config', 'AW-870932547');
    </script>
    <!-- Event snippet for Website traffic conversion page -->
    <script>
        gtag('event', 'conversion', {
            'send_to': 'AW-870932547/-B3DCM6WupQYEMPApZ8D'
        });
    </script>

</body>

</html>
