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
        }
    </style>
@endpush
@section('content')
    <div class="row" style="margin-top: -200px;">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-xl-8 mb-xl-0">
                    <h3 class="font-weight-bold text-white">Data Pembayaran</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        @php

            $statistik = DB::table('virtual_accounts')
                ->leftjoin('jadwals', 'jadwals.id', '=', 'virtual_accounts.tahapan_id')
                ->leftjoin('tahun_akademiks', 'tahun_akademiks.id', '=', 'jadwals.tahun_akademik_id')
                ->selectRaw('
                                                                                                                                                                                    COUNT(CASE WHEN virtual_accounts.status != 2 THEN 1 END) as va_belum_bayar,
                                                                                                                                                                                    COUNT(CASE WHEN virtual_accounts.status = 2 THEN 1 END) as va_sudah_bayar,
                                                                                                                                                                                    SUM(CASE WHEN virtual_accounts.status = 2 THEN jadwals.biaya - virtual_accounts.kurang_bayar END) as total_pendapatan,
                                                                                                                                                                                    SUM(CASE WHEN virtual_accounts.status != 2 THEN jadwals.biaya END) as potensi_pendapatan
                                                                                                                                                                                ')
                ->where('tahun_akademiks.status', 'Aktif')
                ->first();

            // Mengakses hasil
            $va_belum_bayar = $statistik->va_belum_bayar;
            $va_sudah_bayar = $statistik->va_sudah_bayar;
            $total_pendapatan = $statistik->total_pendapatan;
            $potensi_pendapatan = $statistik->potensi_pendapatan;


        @endphp
        @if (Auth::user()->role == 'Admin')
            <div class="col-lg-3 mt-4">
                <div class="card shadow bg-gradient-success card-img-holder text-white">
                    <div class="card-body">
                        <img src="https://themewagon.github.io/purple-react/static/media/circle.953c9ca0.svg"
                            class="card-img-absolute" alt="circle">
                        <h4 class="font-weight-normal mb-3">
                            Total Belum Dibayar
                            <i class="bi bi-graph-up float-right"></i>
                        </h4>
                        <h3 class="mt-4 mb-3">

                            {{ $va_belum_bayar ?? 0}}
                        </h3>
                        <span>Virtual Account</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mt-4">
                <div class="card shadow bg-gradient-primary card-img-holder text-white">
                    <div class="card-body">
                        <img src="https://themewagon.github.io/purple-react/static/media/circle.953c9ca0.svg"
                            class="card-img-absolute" alt="circle">
                        <h4 class="font-weight-normal mb-3">
                            Total Sudah Dibayar
                            <i class="bi bi-graph-up float-right"></i>
                        </h4>
                        <h3 class="mt-4 mb-3">

                            {{ $va_sudah_bayar ?? 0}}
                        </h3>
                        <span>Virtual Account</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mt-4">
                <div class="card shadow bg-gradient-info card-img-holder text-white">
                    <div class="card-body">
                        <img src="https://themewagon.github.io/purple-react/static/media/circle.953c9ca0.svg"
                            class="card-img-absolute" alt="circle">
                        <h4 class="font-weight-normal mb-3">
                            Total Pendapatan
                            <i class="bi bi-graph-up float-right"></i>
                        </h4>
                        <h3 class="mt-4 mb-3">

                            Rp. {{ number_format($total_pendapatan) ?? 0}}
                        </h3>
                        <span>Dari VA Sudah Dibayar</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-3 mt-4">
                <div class="card shadow bg-gradient-danger card-img-holder text-white">
                    <div class="card-body">
                        <img src="https://themewagon.github.io/purple-react/static/media/circle.953c9ca0.svg"
                            class="card-img-absolute" alt="circle">
                        <h4 class="font-weight-normal mb-3">
                            Potensi pendapatan
                            <i class="bi bi-graph-up float-right"></i>
                        </h4>
                        <h3 class="mt-4 mb-3">

                            Rp. {{ number_format($potensi_pendapatan) ?? 0 }}
                        </h3>
                        <span>Dari VA Belum Dibayar</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 mt-4">
                <div class="card shadow">
                    <div class="card-body">
                        <div id="statistikPembayaran"></div>
                    </div>
                </div>
            </div>
        @endif
        <div class="col-12 mt-4">
            <div class="card shadow w-100">
                <div class="card-body">
                    <?php $p = @$_GET['p']; ?>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('pembayaran') }}?p=0"
                                class="nav-link <?php echo $p == '' || $p == '0' ? 'active' : ''; ?>">Belum Dikonfirmasi</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('pembayaran') }}?p=1"
                                class="nav-link <?php echo $p == '1' ? 'active' : ''; ?>">Sudah Dikonfirmasi</a>
                        </li>
                    </ul>
                    <div class="table-responsive mt-4">
                        @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Keuangan')
                            <a href="{{ url('get-notif') }}" type="button" class="btn btn-primary mb-4">
                                Cek Pembayaran
                            </a>
                        @endif
                        <table id="myTable" class="table table-striped" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white" width="5%">No</th>
                                    <th class="bg-dark text-white">No. VA</th>
                                    <th class="bg-dark text-white">Nama</th>
                                    <th class="bg-dark text-white">No Hp</th>
                                    <th class="bg-dark text-white">Email</th>
                                    <th class="bg-dark text-white">Tahap/Gelombang</th>
                                    <th class="bg-dark text-white">Prodi</th>
                                    <th class="bg-dark text-white">Tahapan</th>
                                    <th class="bg-dark text-white">Status</th>
                                    <th class="bg-dark text-white">Biaya</th>
                                    <th class="bg-dark text-white">Kurang Bayar</th>
                                    <th class="bg-dark text-white">Bukti Bayar</th>
                                    {{-- <th class="bg-dark text-white">Update Terakhir</th> --}}
                                    @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Keuangan')
                                        <th class="bg-dark text-white">Konfirmasi</th>
                                        <th class="bg-dark text-white">Aktivasi VA</th>
                                    @endif
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $k => $item)
                                    <tr>
                                        <td class="bg-info text-white">{{ $k + 1 }}</td>
                                        <td class="bg-info text-white">{{ $item->no_va }}</td>
                                        <td style="white-space: nowrap;" class="bg-info text-white">{{ $item->name }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->gelombang }}</td>
                                        <td style="white-space: nowrap;">{{ $item->nama_prodi }}</td>
                                        <td style="white-space: nowrap;">{{ $item->jadwal }}</td>
                                        <td style="white-space: nowrap;">
                                            @if ($item->status == '0')
                                                Belum Konfirmasi
                                            @elseif($item->status == '1')
                                                Sudah Upload Bukti Bayar
                                            @elseif($item->status == '2')
                                                <span class="text-success">Sudah Dikonfirmasi</span>
                                            @elseif($item->status == '3')
                                                Masih Kurang Bayar
                                            @endif
                                        </td>
                                        <td style="white-space: nowrap;">Rp {{ number_format($item->biaya, 2, ',', '.') }}
                                        </td>
                                        <td style="white-space: nowrap;">
                                            @if ($item->kurang_bayar != null)
                                                Rp {{ number_format($item->kurang_bayar, 2, ',', '.') }}
                                            @elseif($item->status == '2')
                                                Rp 0
                                            @else
                                                Rp {{ number_format($item->biaya, 2, ',', '.') }}
                                            @endif
                                        </td>
                                        <td class="text-center">
                                            @if ($item->bukti_bayar != null)
                                                <a href="{{ asset('bukti_bayar') }}/{{ $item->bukti_bayar }}">
                                                    <i style="font-size: 1.5rem;" class="text-info bi bi-file-earmark-text"></i>
                                                </a>
                                            @endif
                                        </td>
                                        {{-- <td style="white-space: nowrap;">
                                            {{ $item->updated_at }}
                                        </td> --}}
                                        @if (Auth::user()->role == 'Admin' || Auth::user()->role == 'Keuangan')
                                            <td class="text-center">
                                                @if ($item->status == '2')
                                                    <i style="font-size: 1.5rem; color: grey;" class="bi bi-check-circle-fill"></i>
                                                @else
                                                    <a href="#" onclick="konfirmasiData({{ $item->va_id }})">
                                                        <i style="font-size: 1.5rem;" class="text-success bi bi-check-circle-fill"></i>
                                                    </a>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                <a href="{{ url('aktivasi-va') }}/{{ $item->va_id }}">
                                                    <i style="font-size: 1.5rem;" class="text-primary bi bi-check-circle-fill"></i>
                                                </a>
                                            </td>
                                        @endif
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Modal -->
@endsection
@push('script')
    <script src="https://cdn.datatables.net/fixedcolumns/4.2.2/js/dataTables.fixedColumns.min.js"></script>
    <!-- <script src="https://code.highcharts.com/maps/highmaps.js"></script> -->
    <script src="https://code.highcharts.com/highcharts.js"></script>
    <script>
        const chartData = @json($grafikData);
    </script>

    <script>
        const categories = chartData.map(item => item.tahap);

        const series = [
            // Dummy legend only
            {
                name: 'Sudah Bayar',
                color: '#51e17e',
                showInLegend: true,
                data: [],
                enableMouseTracking: false
            },
            {
                name: 'Belum Bayar',
                color: '#fc8496',
                showInLegend: true,
                data: [],
                enableMouseTracking: false
            },

            // Data asli (label per batang)
            {
                name: 'MBU - Sudah Bayar',
                data: chartData.map(item => ({
                    y: Number(item.mbu_sudah_bayar),
                    customLabel: 'MBU',
                })),
                color: '#51e17e',
                stack: 'MBU',
                showInLegend: false
            },
            {
                name: 'MBU - Belum Bayar',
                data: chartData.map(item => ({
                    y: Number(item.mbu_belum_bayar),
                    customLabel: 'MBU'
                })),
                color: '#fc8496',
                stack: 'MBU',
                showInLegend: false
            },
            {
                name: 'TRBU - Sudah Bayar',
                data: chartData.map(item => ({
                    y: Number(item.trbu_sudah_bayar),
                    customLabel: 'TRBU'
                })),
                color: '#51e17e',
                stack: 'TRBU',
                showInLegend: false
            },
            {
                name: 'TRBU - Belum Bayar',
                data: chartData.map(item => ({
                    y: Number(item.trbu_belum_bayar),
                    customLabel: 'TRBU'
                })),
                color: '#fc8496',
                stack: 'TRBU',
                showInLegend: false
            },
            {
                name: 'PPKP - Sudah Bayar',
                data: chartData.map(item => ({
                    y: Number(item.ppkp_sudah_bayar),
                    customLabel: 'PPKP'
                })),
                color: '#51e17e',
                stack: 'PPKP',
                showInLegend: false
            },
            {
                name: 'PPKP - Belum Bayar',
                data: chartData.map(item => ({
                    y: Number(item.ppkp_belum_bayar),
                    customLabel: 'PPKP'
                })),
                color: '#fc8496',
                stack: 'PPKP',
                showInLegend: true
            }
        ];

        Highcharts.chart('statistikPembayaran', {
            chart: {
                type: 'column'
            },
            title: {
                text: 'Grafik Pembayaran per Tahap dan Prodi'
            },
            subtitle: {
                text: 'Politeknik Penerbangan Palembang'
            },
            xAxis: {
                categories: categories
            },
            yAxis: {
                min: 0,
                title: {
                    text: 'Jumlah Peserta'
                },
                stackLabels: {
                    enabled: true,
                    formatter: function () {
                        return this.total;
                    }
                }
            },
            legend: {
                reversed: false
            },
            plotOptions: {
                column: {
                    stacking: 'normal',
                    dataLabels: {
                        enabled: true,
                        formatter: function () {
                            // Pastikan hanya satu label yang muncul per kolom (kategori)
                            // Kita hanya menampilkan label untuk bagian terakhir dalam setiap kategori
                            if (this.point.index === 0) {  // Hanya tampilkan untuk index pertama per kategori
                                return this.point.customLabel; // Tampilkan label hanya untuk seri pertama
                            }
                            return null;  // Untuk seri lainnya, tidak ada label
                        },
                        style: {
                            fontWeight: 'bold',
                            color: 'black'
                        }
                    }
                }
            },
            tooltip: {
                headerFormat: '<b>{point.category}</b><br/>',
                pointFormatter: function () {
                    const label = this.customLabel || '';
                    const status = this.series.name.split(' - ')[1];
                    return `${label} - ${status}: <b>${this.y}</b>`;
                }
            },
            series: series
        });

    </script>


    <script>
        $("#myTable").DataTable({
            "ordering": false,
            scrollX: true,
            scrollCollapse: true,
        })

        konfirmasiData = (id) => {
            Swal.fire({
                title: "Yakin Ingin Mengkonfirmasi Pembayaran?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya',
                cancelButtonColor: '#3085d6',
                cancelButtonText: "Batal"

            }).then((result) => {

                if (result.value) {
                    axios.post('/store-konfirmasi-pembayaran', {
                        id
                    })
                        .then((response) => {
                            if (response.data.responCode == 1) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil',
                                    timer: 2000,
                                    showConfirmButton: false
                                })

                                location.reload()

                            } else {
                                Swal.fire({
                                    icon: 'warning',
                                    title: 'Gagal...',
                                    text: response.data.respon,
                                })
                            }
                        }, (error) => {
                            console.log(error);
                        });
                }

            });
        }
    </script>
@endpush