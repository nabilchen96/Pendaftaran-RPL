@extends('backend.app')
@push('style')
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
    </style>
@endpush
@section('content')
    <div class="row" style="margin-top: -200px;">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-xl-8 mb-xl-0">
                    <h3 class="font-weight-bold text-white">Rekap Penilaian</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-4">
            <div class="card shadow w-100">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white" width="5%">No</th>
                                    <th class="bg-dark text-white">No. Daftar</th>
                                    <th class="bg-dark text-white">Name</th>
                                    <th class="bg-dark text-white">Prodi Pilihan</th>
                                    <th class="bg-dark text-white">
                                        Nilai
                                    </th>
                                    <th class="bg-dark text-white" width="5%"></th>
                                    <th class="bg-dark text-white" width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($catar as $k => $item)
                                    <tr>
                                        <td class="bg-info text-white">{{ $k + 1 }}</td>
                                        <td class="bg-info text-white">{{ $item->no_pendaftaran }}</td>
                                        <td class="bg-info text-white">{{ $item->name }}</td>
                                        <td>{{ $item->nama_prodi }}</td>
                                        <td>
                                            <?php
                                            
                                            $nilai = DB::table('penilaians as pe')
                                                ->leftjoin('jadwals as j', 'j.id', '=', 'pe.tahapan_id')
                                                ->where('pe.catar_id', $item->id)
                                                ->orderBy('j.id')
                                                ->where('j.tahun_akademik_id', $item->tahun_akademik_id)
                                                ->get();
                                            
                                            ?>

                                            <ul>
                                                @if (Auth::user()->role != 'Pendaftar')
                                                    <li>
                                                        <a href="{{ url('verifikasi-berkas') }}/{{ $item->id }}">
                                                            <i class="text-success bi bi-folder-check"></i> Lihat Berkas
                                                        </a>
                                                    </li>
                                                @endif
                                                @foreach ($nilai as $item)
                                                    <li>{{ $item->jadwal }}
                                                        <ul>
                                                            <li>Nilai : {{ $item->nilai }}</li>
                                                            <li>Status: {{ $item->is_passed }}</li>
                                                        </ul>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </td>
                                        <td></td>
                                        <td></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            getData()
        })

        function getData() {
            $("#myTable").DataTable({
                "ordering": false,
            })
        }
    </script>
@endpush
