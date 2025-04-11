@extends('backend.app')
@push('style')
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.2.2/css/fixedColumns.dataTables.min.css">
    <style>
        #myTable_filter input {
            height: 29.67px !important;
        }

        #myTable_length select {
            height: 29.67px !important;
        }

        .btn {
            border-radius: 50px !important;
        }

        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #9e9e9e21 !important;
        }

        th,
        td {
            white-space: nowrap;
            vertical-align: top !important;
        }
    </style>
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
@endpush
@section('content')
    @php
        $data_user = Auth::user();
    @endphp
    <div class="row" style="margin-top: -200px;">
        <div class="col-md-12 grid-margin">
            <div class="row">
                <div class="col-12 col-xl-8 mb-4 mb-xl-0">
                    <h3 class="font-weight-bold text-white">Dashboard</h3>
                    <h6 class="font-weight-normal mb-0 text-white">Hi, {{ @$data_user->name }}. Welcome back to Sipencatar
                        Mandiri</h6>
                </div>
            </div>
        </div>
    </div>
    <!-- <div class="row">
                                                                                    <div class="col-lg-12">
                                                                                        <ul class="nav-x nav-lt-tab-x" style="padding-left: 0px; border: 0; margin-top: -20px; margin-bottom: 25px;"
                                                                                            role="tablist">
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
                                                                                            <li class="nav-item-x" style="margin-right: 13px;">
                                                                                                <a href="">
                                                                                                    <div class="card" style="
                                                                                                        background-image: linear-gradient(360deg, black, transparent), 
                                                                                                        url('https://lh5.googleusercontent.com/p/AF1QipNQoAc3oaLFLN0RZu_v2oV2qYoTXT7HA7ncWmOk=w426-h240-k-no'); 
                                                                                                        background-position: center;
                                                                                                        background-size: cover;
                                                                                                        width: 360px; 
                                                                                                        min-height: 200px;
                                                                                                        border-radius: 10px; 
                                                                                                        border: none;">
                                                                                                        <div class="card-body" style="white-space: normal;">
                                                                                                            <div>
                                                                                                                <h6 style="text-align: center;" class="card-title text-white">
                                                                                                                    📺Saksikan Video menark lainnya di Youtube Poltekbang Palembang 🚀
                                                                                                                </h6>
                                                                                                            </div>
                                                                                                        </div>
                                                                                                    </div>
                                                                                                </a>
                                                                                            </li>
                                                                                        </ul>
                                                                                    </div>
                                                                                </div> -->
    <div class="row">
        @if (Auth::user()->role == 'Pendaftar')
            <div class="col-md-12 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h3>Informasi Seleksi</h3>
                        <p class="mt-3">
                            Anda saat ini berada pada tahap <b>{{ $pembayaran->jadwal }}</b>.
                            Silahkan mempersiapkan syarat dan ketentuan yang ada pada pengumuman sipencatar mandiri
                            Politeknik Penerangan Palembang
                            di <a href="https://poltekbangplg.ac.id">poltekbangplg.ac.id</a>.
                            @if ($pembayaran->status_berkas == 'Lolos Berkas' && $pembayaran->alasan_ditolak != null)
                                    <br>
                                <p>
                                    <b><i>Catatan Tambahan: </i></b>
                                    <br> {{ $pembayaran->alasan_ditolak }}
                                </p>
                            @endif
                        </p>
                        <hr>
                        <h3>Informasi Pembayaran</h3>
                        @if ($pembayaran->status == 0)
                            <p class="mt-3">
                                Silahkan melakukan pembayaran <b>biaya {{ $pembayaran->jadwal }}</b> sebesar
                                <b>Rp {{ number_format($pembayaran->biaya, 2, ',', '.') }}</b> melalui:
                            <ul>
                                <li>
                                    Mandiri Virtual Account.
                                    Nomor Virtual Account anda adalah: <b>{{ $pembayaran->no_va }}</b>.
                                    {{-- Pembayaran dapat
                                    dilaksanakan mulai tanggal <b>{{ @$pembayaran->tanggal_mulai }} pukul 12:01 s/d
                                        {{ @$pembayaran->tanggal_selesai }} pukul 14:00</b>. --}}
                                    VA otomatis aktif paling cepat 5 menit. Batas pembayaran di tanggal
                                    {{ @$pembayaran->tanggal_selesai }}.
                                    Pembayaran otomatis dikonfirmasi 1x24 jam. Atau bisa konfirmasi pembayaran pada link berikut
                                    <a href="#" data-toggle="modal" data-target="#modal">Konfirmasi Pembayaran</a>
                                </li>
                                <li>
                                    Atau transfer langsung ke rekening Poltekbang Palembang atas nama <b>RPL 014 BLU POLTEKBANG
                                        PLG</b>
                                    di nomor rekening
                                    <b>1130011724238</b>.
                                    <ul>
                                        <li>Format keterangan saat transfer dan saat konfirmasi <b>{{ $pembayaran->no_va }}
                                                {{ @$data_user->name }}</b></li>
                                        <li>Konfirmasi pembayaran melalui link berikut
                                            <a href="#" data-toggle="modal" data-target="#modal">
                                                Konfirmasi Pembayaran.
                                            </a>
                                        </li>
                                        <li>
                                            Dan konfirmasi ke nomor whatsapp admin di <b>0811-789-8081</b>
                                        </li>
                                    </ul>
                                </li>
                            </ul>
                            <span style="font-size: 14px;">
                                Jika memiliki kendala terkait dengan pembayaran silahkan menghubungi whatsapp admin di
                                <b>0811-789-8081</b>
                            </span>
                            </p>
                        @elseif($pembayaran->status == 1)
                            <p class="mt-3">
                                Terimakasih telah melakukan konfirmasi pembayaran <b>biaya {{ $pembayaran->jadwal }}</b>.
                                Pembayaran otomatis dikonfirmasi 1x24 jam.
                                Jika Anda ingin mengupload ulang bukti bayar, silahkan klik <a data-toggle="modal"
                                    data-target="#modal" href="#">Upload Ulang</a>
                            </p>
                        @elseif($pembayaran->status == 2)
                            <p class="mt-3">
                                Terimakasih, status pembayaran biaya <b>{{ $pembayaran->jadwal }}</b> anda sebesar <b>Rp
                                    {{ number_format($pembayaran->biaya, 2, ',', '.') }}</b> telah dikonfirmasi.
                                @if ($pembayaran->jadwal == 'Pendaftaran (tahap I Seleksi Administrasi)')
                                    Silahkan mengisi kelengkapan data dan berkas di menu data catar
                                @else
                                    Silahkan mengikuti tata cara seleksi yang ada di pengumuman
                                @endif
                            </p>
                        @elseif($pembayaran->status == 3)
                            <p class="mt-3">
                                Status pembayaran biaya <b>{{ $pembayaran->jadwal }}</b> belum dikonfirmasi, karena anda
                                masih kurang bayar sebesar Rp {{ number_format($pembayaran->kurang_bayar) }}. Jika Anda
                                ingin mengupload ulang bukti bayar,
                                silahkan klik <a data-toggle="modal" data-target="#modal" href="#">Upload Bukti
                                    Bayar</a>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="card shadow">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="myTable" class="table table-striped table-bordered" width="100%">
                                <thead>
                                    <tr>
                                        <th width="150px" class="bg-dark text-white">Jadwal</th>
                                        <th width="15%" style="white-space: nowrap;" class="bg-dark text-white">Mulai</th>
                                        <th width="15%" style="white-space: nowrap;" class="bg-dark text-white">Selesai</th>
                                        <th width="200px" class="bg-dark text-white">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php

                                        $jadwal = DB::table('jadwals as j')
                                            ->leftjoin('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                                            ->leftjoin('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
                                            ->where('ta.status', 'Aktif')
                                            ->where('j.gelombang_id', $pembayaran->gelombang_id)
                                            ->get();

                                    @endphp
                                    @foreach ($jadwal as $item)
                                        <tr>
                                            <td width="150px">{{ $item->jadwal }}</td>
                                            <td style="white-space: nowrap;">
                                                {{ date('d-m-Y', strtotime($item->tanggal_mulai)) }}
                                            </td>
                                            <td style="white-space: nowrap;">
                                                {{ date('d-m-Y', strtotime($item->tanggal_selesai)) }}
                                            </td>
                                            <td width="200px">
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
                </div>
            </div>
        @elseif(Auth::user()->role == 'Admin')
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <div id="prodiPilihan"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-6 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <div id="statusPendaftar"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-4">
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="home-tab" data-bs-toggle="tab" data-bs-target="#home" type="button"
                            role="tab" aria-controls="home" aria-selected="true"><i class="bi bi-geo-alt"></i> Peta
                            Sebaran</button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                            role="tab" aria-controls="profile" aria-selected="false"><i class="bi bi-bar-chart"></i> Diagram
                            Batang</button>
                    </li>
                </ul>
                <div class="tab-content p-0" style="border: none;" id="myTabContent">
                    <div class="card shadow tab-pane fade show active" role="tabpanel" id="home">
                        <div class="card-body">
                            <div id="container" style="height: 600px; width: 100%"></div>
                        </div>
                    </div>
                    <div class="card shadow tab-pane fade" role="tabpanel" id="profile">
                        <div class="card-body">
                            <div id="wilayahPendaftar" style="height: 600px; width: 100%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <div id="statistikPendaftar"></div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <div id="statistikPendaftarTahunan"></div>
                    </div>
                </div>
            </div>
        @elseif(Auth::user()->role == 'Panitia')
            <div class="col-12">
                <div class="card shadow w-100">
                    <div class="card-body">
                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            @php
                                $gelombang = DB::table('gelombangs')
                                    ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                                    ->select(
                                        'gelombangs.*'
                                    )
                                    ->where('tahun_akademiks.status', 'Aktif')
                                    ->get();

                                $data = DB::table('jadwals as j')
                                    ->join('tahun_akademiks as ta', 'ta.id', '=', 'j.tahun_akademik_id')
                                    ->join('gelombangs as g', 'g.id', '=', 'j.gelombang_id')
                                    ->where('ta.status', 'Aktif')
                                    ->select(
                                        'j.id',
                                        'j.jadwal',
                                        'j.tanggal_mulai',
                                        'j.tanggal_selesai',
                                        'j.keterangan',
                                        'j.biaya',
                                        'j.kategori',
                                        'g.gelombang',
                                        'j.gelombang_id'
                                    );

                                if (Request('id_gelombang')) {
                                    $data = $data->where('gelombang_id', Request('id_gelombang'))->get();
                                } else {
                                    $data = $data->where('gelombang_id', @$data->get()[0]->gelombang_id)->get();
                                }
                            @endphp
                            @foreach ($gelombang as $k => $i)
                                <li class="nav-item" role="presentation">
                                    <a href="{{ url('dashboard') }}?id_gelombang={{ $i->id }}"
                                        class="nav-link 
                                                                                                                                                                                                                                                                                                                                                                                                                                                @if(Request('id_gelombang'))
                                                                                                                                                                                                                                                                                                                                                                                                                                                    {{ Request('id_gelombang') == $i->id ? 'active' : ''}}
                                                                                                                                                                                                                                                                                                                                                                                                                                                @elseif($k == 0)
                                                                                                                                                                                                                                                                                                                                                                                                                                                    active
                                                                                                                                                                                                                                                                                                                                                                                                                                                @endif
                                                                                                                                                                                                                                                                                                                                                                                                                                                ">
                                        {{ $i->gelombang }}
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <br>
                        <div class="table-responsive">
                            <table id="myTable" class="table table-striped" style="width: 100%;">
                                <thead>
                                    <tr>
                                        <th class="bg-dark text-white" width="5%">No</th>
                                        <th class="bg-dark text-white" width="150px">Jadwal</th>
                                        <th class="bg-dark text-white">Tahap</th>
                                        <th class="bg-dark text-white">kategori</th>
                                        <th class="bg-dark text-white">Mulai</th>
                                        <th class="bg-dark text-white">Selesai</th>
                                        <th class="bg-dark text-white" width="25%">Keterangan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($data as $k => $item)
                                        <tr>
                                            <td class="bg-info text-white">{{ $k + 1 }}</td>
                                            <td class="bg-info text-white" width="150px">{{ $item->jadwal }}</td>
                                            <td>{{ $item->gelombang }}</td>
                                            <td>{{ $item->kategori }}</td>
                                            <td style="white-space: nowrap;">{{ $item->tanggal_mulai }}</td>
                                            <td style="white-space: nowrap;">{{ $item->tanggal_selesai }}</td>
                                            <td>
                                                {{ $item->keterangan }} <br><br>

                                                <b>Biaya</b><br>
                                                Rp {{ number_format($item->biaya, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form" enctype="multipart/form-data">
                    @if (Auth::user()->role == 'Pendaftar')
                        <div class="modal-header p-3">
                            <h5 class="modal-title" id="exampleModalLabel">Form Konfirmasi</h5>
                        </div>
                        <div class="modal-body">
                            <input type="hidden" value="{{ $pembayaran->catar_id }}" name="catar_id" id="catar_id">
                            <input type="hidden" value="{{ $pembayaran->tahapan_id }}" name="tahapan_id" id="tahapan_id">
                            <div class="form-group">
                                <label>Jumlah Pembayaran <sup class="text-danger">*</sup></label>
                                <input name="jumlah_pembayaran" id="jumlah_pembayaran" type="number"
                                    class="form-control form-control-sm" required placeholder="Jumlah Pembayaran">
                            </div>
                            <div class="form-group">
                                <label>Channel Pembayaran <sup class="text-danger">*</sup></label>
                                <input name="channel_pembayaran" id="channel_pembayaran" type="text"
                                    class="form-control form-control-sm" required placeholder="Channel Pembayaran">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Bayar <sup class="text-danger">*</sup></label>
                                <input name="tanggal_bayar" id="tanggal_bayar" type="date" class="form-control form-control-sm"
                                    required placeholder="Tanggal Bayar">
                            </div>
                            <div class="form-group">
                                <label>Tanggal Konfirmasi <sup class="text-danger">*</sup></label>
                                <input name="tanggal_konfirmasi" id="tanggal_konfirmasi" type="date"
                                    class="form-control form-control-sm" required placeholder="Tanggal Konfirmasi">
                            </div>
                            <div class="form-group">
                                <label>Bukti Bayar <sup class="text-danger">*</sup></label>
                                <input type="file" onchange="checkFile()" id="bukti_bayar" style="padding: 9px;"
                                    class="form-control" name="bukti_bayar" accept="image/*" required>
                            </div>
                        </div>
                        <div class="modal-footer p-3">
                            <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
                            <button id="tombol_kirim" class="btn btn-primary btn-sm">Submit</button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <!-- <script src="https://code.highcharts.com/highcharts.js"></script> -->
    <script src="https://cdn.datatables.net/fixedcolumns/4.2.2/js/dataTables.fixedColumns.min.js"></script>
    <!-- <script src="https://code.highcharts.com/highcharts.js"></script> -->
    <script src="https://code.highcharts.com/maps/highmaps.js"></script>
    <!-- <script src="https://code.highcharts.com/maps/modules/exporting.js"></script> -->
    <script src="https://code.highcharts.com/mapdata/countries/id/id-all.js"></script>
    <script>
        fetch('/statistik-wilayah-pendaftar')
            .then(response => response.json())
            .then(data => {
                Highcharts.mapChart('container', {
                    chart: {
                        map: 'countries/id/id-all' // ✅ ini yang benar
                    },
                    title: {
                        text: 'Statistik Pendaftar Berdasarkan Provinsi'
                    },
                    subtitle: {
                        text: 'Data Dihitung Berdasarkan Kode NIK'
                    },
                    colorAxis: {
                        min: 0
                    },
                    series: [{
                        data: data,
                        name: 'Total User',
                        states: {
                            hover: {
                                color: '#BADA55'
                            }
                        },
                        dataLabels: {
                            enabled: true,
                            format: '{point.name}'
                        }
                    }]
                });
            });
    </script>
    <script>
        axios.get('/pilihan-prodi').then(function (res) {

            let prodi = res.data.map(function (e) {
                return e.nama_prodi
            })

            let total = res.data.map(function (e) {
                return e.total_catar
            })

            pilihanProdi(prodi, total)
        })

        axios.get('/status-pendaftar').then(function (res) {

            let jadwal = res.data.map(function (e) {
                return e.gelombang
            })

            let total_catar = res.data.map(function (e) {
                return e.total_catar
            })

            statusPendaftar(jadwal, total_catar)
        })

        axios.get('/statistik-pendaftar').then(function (res) {

            let tanggal = res.data.map(function (e) {
                return e.created_date
            })

            let total_pendaftar = res.data.map(function (e) {
                return e.total_pendaftar
            })

            statistikPendaftar(tanggal, total_pendaftar)
        })

        axios.get('/statistik-wilayah-pendaftar').then(function (res) {

            let nama = res.data.map(function (e) {
                return e.nama
            })

            let total_pendaftar = res.data.map(function (e) {
                return e.value
            })

            statistikWilayahPendaftar(nama, total_pendaftar)
        })
        var seriesData = [];
        var categories = [];
        axios.get('/statistik-pendaftar-tahunan').then(function (res) {
            res.data.forEach(function (item) {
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
            Highcharts.chart('statistikPendaftarTahunan', {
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

        function pilihanProdi(prodi, total) {
            Highcharts.chart('prodiPilihan', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Program Studi Pilihan'
                },
                subtitle: {
                    text: 'Politeknik Penerbangan Palembang'
                },
                xAxis: {
                    categories: prodi,
                    crosshair: true
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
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
                        pointPadding: 0.2,
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true
                        }
                    },
                },
                series: [{
                    name: 'Program Studi',
                    data: total

                }]
            });
        }

        function statistikWilayahPendaftar(nama, total_pendaftar) {
            // Fungsi buat warna hex acak
            const getRandomColor = () => {
                return '#' + Math.floor(Math.random() * 16777215).toString(16).padStart(6, '0');
            };

            // Gabungkan nilai dan warna acak
            const dataWarna = total_pendaftar.map(jumlah => ({
                y: jumlah,
                color: getRandomColor()
            }));

            Highcharts.chart('wilayahPendaftar', {
                chart: {
                    type: 'bar'
                },
                title: {
                    text: 'Provinsi Pendaftar'
                },
                subtitle: {
                    text: 'Data Dihitung Berdasarkan Kode NIK'
                },
                xAxis: {
                    categories: nama,
                    crosshair: true
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
                    }
                },
                tooltip: {
                    headerFormat: '<span style="font-size:10px">{point.key}</span><table>',
                    pointFormat: '<tr><td style="color:{point.color};padding:0">{series.name}: </td>' +
                        '<td style="padding:0"><b>{point.y:.1f}</b></td></tr>',
                    footerFormat: '</table>',
                    shared: true,
                    useHTML: true
                },
                plotOptions: {
                    bar: {
                        stacking: 'normal',
                        dataLabels: {
                            enabled: true,
                            formatter: function () {
                                return this.point.y > 0 ? `${this.point.y}` : null;
                            },
                            style: {
                                fontWeight: 'bold',
                                color: 'black'
                            }
                        }
                    }
                },
                series: [{
                    name: 'Provinsi',
                    data: dataWarna
                }]
            });
        }


        function statusPendaftar(jadwal, total_catar) {
            Highcharts.chart('statusPendaftar', {
                chart: {
                    type: 'column'
                },
                title: {
                    text: 'Tahapan Pilihan'
                },
                subtitle: {
                    text: 'Politeknik Penerbangan Palembang'
                },
                xAxis: {
                    categories: jadwal,
                    crosshair: true
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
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
                        pointPadding: 0.2,
                        borderWidth: 0,
                        dataLabels: {
                            enabled: true
                        }
                    }
                },
                series: [{
                    name: 'Tahapan/Gelombang',
                    data: total_catar

                }]
            });
        }

        function statistikPendaftar(tanggal, total_pendaftar) {
            Highcharts.chart('statistikPendaftar', {
                chart: {
                    type: 'line'
                },
                title: {
                    text: 'Statistik Pendaftar'
                },
                subtitle: {
                    text: 'Politeknik Penerbangan Palembang'
                },
                xAxis: {
                    categories: tanggal,
                    crosshair: true
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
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
                    line: {
                        dataLabels: {
                            enabled: true
                        },
                    }
                },
                series: [{
                    name: 'Statistik Pendaftar Harian',
                    data: total_pendaftar

                }]
            });
        }

        function statistikPendaftarTahunan(tanggal, total_pendaftar) {
            Highcharts.chart('statistikPendaftarTahunan', {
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
                    categories: categories,
                    crosshair: true,
                },
                yAxis: {
                    min: 0,
                    title: {
                        text: ''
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
                        pointPadding: 0.2,
                        borderWidth: 0
                    },
                    series: {
                        stacking: 'normal' // Menyatakan bahwa series akan di-stacked
                    }
                },
                series: seriesData
            });
        }
    </script>
    <script>
        $("#myTable").DataTable({
            "ordering": false,
            scrollX: true,
            scrollCollapse: true,
        })

        checkFile = () => {
            let fileInput = document.getElementById("bukti_bayar");

            let filePath = fileInput.value;

            // // Allowing file type
            let allowedExtensions = /(\.jpg|\.png|\.jpeg|\.JPG|\.PNG|\.JPEG)$/i;

            if (fileInput.files[0].size > 512000) { // 2 MB
                alert('Maksimal file 500kb');
                fileInput.value = '';
                return false;
            } else if (!allowedExtensions.exec(filePath)) {
                alert('Format File Harus .jpg');
                fileInput.value = '';
                return false;
            }

        }
    </script>
    <script>
        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                method: 'post',
                url: '/store-bukti-bayar',
                data: formData,
            })
                .then(function (res) {
                    //handle success         
                    if (res.data.responCode == 1) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: res.data.respon,
                            timer: 3000,
                            showConfirmButton: false
                        })

                        location.reload()

                    } else {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Ada kesalahan',
                            text: `Cek kembali data yang anda inputkan`,
                        })
                    }

                    document.getElementById("tombol_kirim").disabled = false;
                })
                .catch(function (res) {
                    document.getElementById("tombol_kirim").disabled = false;
                    //handle error
                    console.log(res);
                });
        }
    </script>
@endpush