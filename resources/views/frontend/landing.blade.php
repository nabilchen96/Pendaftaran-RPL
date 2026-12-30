<!DOCTYPE html>
<html lang="id">

<head>
    <title>Pendaftaran RPL | Politeknik Penerbangan Palembang</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/css/owl.carousel.min.css') }} ">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/owl-carousel/css/owl.theme.default.css') }} ">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/mdi/css/materialdesignicons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/vendors/aos/css/aos.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}">
    <link rel="stylesheet" href="{{ asset('skydash/vendors/datatables.net-bs4/dataTables.bootstrap4.css') }}">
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
    <link rel="stylesheet" href="{{ asset('frontend/css/portal-rpl.css') }}">
</head>

<body class="portal-public" id="body" data-spy="scroll" data-target=".navbar" data-offset="100">
    <header id="header-section">
        <nav class="navbar navbar-expand-lg" id="navbar">
            <div class="container">
                <div class="navbar-brand-wrapper d-flex align-items-center">
                    <a class="portal-brand" href="{{ url('/') }}">
                        <img src="{{ asset('frontend/images/logo.png') }}" alt="" width="42" height="42">
                        <span>Pendaftaran RPL<small>Poltekbang Palembang</small></span>
                    </a>
                    <button class="navbar-toggler ml-auto" type="button" data-toggle="collapse"
                        data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
                        aria-expanded="false" aria-label="Buka navigasi">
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
                                aria-expanded="false" aria-label="Tutup navigasi">
                                <span class="close-icon toggle-icon mdi mdi-close navbar-toggler-icon pl-5"></span>
                            </button>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="{{ url('/') }}">Beranda</a>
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
                            <a class="nav-link" href="{{ url('register') }}">Daftar</a>
                        </li>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <section class="banner portal-hero" aria-labelledby="portal-title">
        <div class="container portal-hero-grid">
            <div>
                <p class="portal-eyebrow">Politeknik Penerbangan Palembang</p>
                <h1 id="portal-title">Pendaftaran RPL Tipe A</h1>
                <p class="portal-intro">Ajukan Rekognisi Pembelajaran Lampau untuk melanjutkan studi Sarjana Terapan Teknologi Rekayasa Bandar Udara.</p>
                <div class="portal-actions">
                    <a href="{{ url('register') }}" class="btn btn-primary">Mulai pendaftaran</a>
                    <a href="{{ url('login') }}" class="btn portal-outline">Masuk ke akun</a>
                </div>
                <a class="portal-resource" href="#faq">Lihat persyaratan dan dokumen</a>
            </div>
            <figure class="portal-video">
                <iframe src="https://www.youtube.com/embed/aoFsFrABBZg"
                    title="Video profil Politeknik Penerbangan Palembang" loading="lazy"
                    referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                <figcaption><a href="https://www.youtube.com/watch?v=aoFsFrABBZg">Video profil kampus</a></figcaption>
            </figure>
        </div>
    </section>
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
    {{-- <div class="content-wrapper">
        <div class="container">
            <img width="100%" src="{{ asset('tahapan.jpeg') }}" alt="">
        </div>
    </div> --}}

    <div id="statistik"></div>
    <div class="content-wrapper">
        <div class="container">
            <section class="features-overview" id="features-section">

                <div class="content-header">
                    <h2>Statistik pendaftar</h2>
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
                    <h2>Jadwal pendaftaran</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Jadwal Politeknik Penerbangan Palembang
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
                    <h2>Informasi</h2>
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

    <section class="container mb-5 rpl-faq" id="faq" aria-labelledby="rpl-faq-title">
        <h2 id="rpl-faq-title">Pertanyaan umum</h2>
        <details>
            <summary>Bagaimana cara mendaftar RPL Tipe A?</summary>
            <p><a href="{{ url('register') }}">Buat akun</a>, lalu <a href="{{ url('login') }}">masuk</a> dan buka <strong>Kelengkapan Data</strong>. Isi biodata, riwayat pendidikan dan pekerjaan, pilih mata kuliah, lalu lengkapi dokumen yang diminta.</p>
        </details>
        <details>
            <summary>Siapa yang dapat mendaftar?</summary>
            <p>Lulusan D-III Teknik Listrik Bandara, Mekanikal, Teknik Bangunan dan Landasan, atau Teknologi Bandar Udara. Lulusan D-III Teknik Sipil, Elektro, Mesin, atau Dirgantara harus memiliki pengalaman kerja relevan sekurang-kurangnya satu tahun.</p>
        </details>
        <details>
            <summary>Apa perbedaan transfer dan perolehan kredit?</summary>
            <p>Transfer kredit menilai kesetaraan mata kuliah dari pendidikan tinggi sebelumnya. Perolehan kredit menilai capaian dari pembelajaran nonformal, informal, atau pengalaman kerja melalui evaluasi diri dan portofolio.</p>
        </details>
        <details>
            <summary>Dokumen apa yang perlu disiapkan?</summary>
            <p>Siapkan identitas, ijazah, transkrip, dan Daftar Riwayat Hidup F07 yang ditandatangani. Siapkan silabus atau RPS untuk transfer kredit. Untuk perolehan kredit, lengkapi Formulir Evaluasi Diri (FED) dan portofolio beserta daftar bukti. Bagian Kelengkapan Data menampilkan dokumen yang diperlukan sesuai pengajuan.</p>
        </details>
        <details>
            <summary>Di mana saya melihat jadwal dan cara pembayaran?</summary>
            <p>Periksa <a href="#jadwal">jadwal pendaftaran</a> di beranda. Setelah masuk, buka <strong>Pembayaran</strong> untuk melihat informasi tagihan. Jika pembayaran menggunakan Virtual Account, lihat <a href="{{ asset('tata_cara_va.pdf') }}">panduan pembayaran VA</a>.</p>
        </details>
        <details>
            <summary>Ke mana saya dapat bertanya tentang Pendaftaran RPL?</summary>
            <p>Hubungi Politeknik Penerbangan Palembang melalui <a href="mailto:info@poltekbangplg.ac.id">info@poltekbangplg.ac.id</a> atau <a href="tel:+62711410930">0711-410930</a>.</p>
        </details>
    </section>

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
    <script src="{{ asset('frontend/vendors/popper/popper.min.js') }}"></script>
    <script src="{{ asset('frontend/vendors/bootstrap/bootstrap.min.js') }}"></script>
    <script src="{{ asset('frontend/vendors/owl-carousel/js/owl.carousel.min.js') }}"></script>
    <script src="{{ asset('frontend/vendors/aos/js/aos.js') }}"></script>
    <script src="{{ asset('frontend/js/landingpage.js') }}"></script>
    <script src="{{ asset('skydash/vendors/datatables.net/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('skydash/vendors/datatables.net-bs4/dataTables.bootstrap4.js') }}"></script>
    <script src="{{ asset('frontend/js/rpl-datatables.js') }}"></script>
    <script src="{{ asset('js/highcharts/highcharts.js') }}"></script>
    <script src="https://unpkg.com/axios@0.27.2/dist/axios.min.js"></script>
    <script>
        if ($.fn.DataTable) {
            $("#myTable").DataTable({ ordering: false });
        }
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
