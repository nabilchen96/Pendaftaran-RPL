<!DOCTYPE html>
<html lang="en">

<head>
    <title>Sipencatar Mandiri Politeknik Penerbangan Palembang</title>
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
</head>

<body id="body" data-spy="scroll" data-target=".navbar" data-offset="100">
    <header id="header-section">
        <nav class="navbar navbar-expand-lg pl-3 pl-sm-0" style="background-color: #d3d8e2;" id="navbar">
            <div class="container" data-aos="fade-down">
                <div class="navbar-brand-wrapper d-flex w-100">
                    <img class="icon-image d-none d-lg-block" src="{{ asset('frontend/images/logo.png') }}"
                        style="margin-top: -5px; width: 13%;" alt="">
                    <img class="icon-image d-lg-none" src="{{ asset('frontend/images/logo.png') }}"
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
                            <a class="nav-link @if (Request::is('/')) active @endif" href="{{ url('/') }}"></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#jadwal"></a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link @if (Request::is('/')) active @endif" href="{{ url('/') }}">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#jadwal">Jadwal</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#berita">Informasi</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#faq">FAQ</a>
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
                        {{-- Aplikasi Penerimaan Calon Taruna Baru --}}
                    </h2>

                    <p class="text-left mb-5">
                        Aplikasi Pendaftaran Online Seleksi Penerimaan Calon Taruna Jalur Mandiri di Politeknik
                        Penerbangan Palembang
                    </p>
                    <div class="d-flex justify-content-start">
                        <a href="{{ url('login') }}" class="btn btn-primary mr-3">
                            <span class="mdi mdi-lock"></span> Login</a>

                        <a href="{{ url('register') }}" class="btn btn-warning">
                            <span class="mdi mdi-lock"></span> Register</a>
                    </div>

                </div>
                <div class="col-lg-6">
                    <iframe width="100%" height="350" src="https://www.youtube.com/embed/qTLzrxZliMw"
                        title="Video Profil Politeknik Penerbangan Palembang 2024" frameborder="0"
                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share"
                        referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
                </div>
            </div>
            <br><br>
        </div>
    </div>
    <div id="jadwal"></div>
    <div class="content-wrapper">
        <div class="container">
            <section class="features-overview" id="features-section">
                <div class="content-header">
                    <h2>Jadwal</h2>
                    <h6 class="section-subtitle text-muted mb-4">
                        Jadwal Sipencatar Mandiri <br> Politeknik Penerbangan Palembang
                    </h6>
                </div>

                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    @php
                        $gelombang = DB::table('gelombangs')
                            ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                            ->select(
                                'gelombangs.*'
                            )
                            ->where('tahun_akademiks.status', 'Aktif')
                            ->get();
                    @endphp
                    @foreach ($gelombang as $k => $i)
                        <li class="nav-item" role="presentation">
                            <a href="?id_gelombang={{ $i->id }}#jadwal" class="nav-link 
                                    @if(Request('id_gelombang'))
                                        {{ Request('id_gelombang') == $i->id ? 'bg-info text-white' : ''}}
                                    @elseif($k == 0)
                                        bg-info text-white 
                                    @endif
                                    ">
                                🗓️ Jadwal {{ $i->gelombang }}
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
                                        ->where('ta.status', 'Aktif');

                                    if (Request('id_gelombang')) {
                                        $jadwal = $jadwal->where('gelombang_id', Request('id_gelombang'))->get();
                                    } else {
                                        $jadwal = $jadwal->where('gelombang_id', @$jadwal->get()[0]->gelombang_id)->get();
                                    }

                                @endphp
                                @foreach ($jadwal as $item)
                                    <tr>
                                        <td width="30%">
                                            {{ $item->jadwal }}
                                        </td>
                                        <td width="15%">{{ date('d-m-Y', strtotime($item->tanggal_mulai)) }}</td>
                                        <td width="15%">{{ date('d-m-Y', strtotime($item->tanggal_selesai)) }}</td>
                                        <td>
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
    <div id="berita"></div>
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
                    <div id="post" class="row">

                    </div>
                    <div style="margin-top: 20px; border-radius: 15px;">
                    </div>
                </div>
            </section>
        </div>
    </div>

    <iframe class="embed-responsive"
        src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d15938.708954153537!2d104.6991992!3d-2.9089414!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x5e411b86b9a1b4e9!2sPoliteknik%20Penerbangan%20Palembang!5e0!3m2!1sid!2sid!4v1613966893900!5m2!1sid!2sid"
        height="420" title="poltekbangplg" style="border:0" allowfullscreen></iframe>

    <div class="container">
        <section class="contact-details" id="contact-details-section">
            <div class="row text-center text-md-left mt-5">
                <div class="col-12 col-md-6 col-lg-3 grid-margin">
                    <img src="{{ asset('frontend/images/logo.png') }}" width="30%" alt="" class="pb-2">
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
    <script>
        AOS.init();

        $("#myTable").DataTable({
            "ordering": false,
        })
    </script>
    <script src="https://unpkg.com/axios@0.27.2/dist/axios.min.js"></script>
    <script>
        axios.get('https://poltekbangplg.ac.id/wp-json/wp/v2/posts?categories=107').then(function (res) {

            console.log(res.data);

            let postData = ''
            let stop = false

            res.data.forEach((e, i) => {

                if (i === 6) {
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
                                    <img src="${e.jetpack_featured_media_url}" width="100%"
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


            document.querySelector('#post').innerHTML = postData
        })
    </script>
</body>

</html>