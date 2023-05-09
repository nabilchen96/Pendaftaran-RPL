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
                    <h3 class="font-weight-bold text-white">Data User</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-4">
            <div class="card w-100">
                <div class="card-body">
                    <div class="table-responsive">
                        <table id="myTable" class="table table-striped" style="width: 100%;">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white" width="5%">No</th>
                                    <th class="bg-dark text-white">No. Daftar</th>
                                    <th class="bg-dark text-white">Nama</th>
                                    <th class="bg-dark text-white">Email</th>
                                    <th class="bg-dark text-white">Prodi</th>
                                    <th class="bg-dark text-white">Tahapan</th>
                                    <th class="bg-dark text-white">Status</th>
                                    <th class="bg-dark text-white">Biaya</th>
                                    <th class="bg-dark text-white" width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($data as $k => $item)
                                    <tr>
                                        <td class="bg-info text-white">{{ $k + 1 }}</td>
                                        <td class="bg-info text-white">{{ $item->no_pendaftaran }}</td>
                                        <td style="white-space: nowrap;" class="bg-info text-white">{{ $item->name }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td style="white-space: nowrap;">{{ $item->nama_prodi }}</td>
                                        <td style="white-space: nowrap;">{{ $item->jadwal }}</td>
                                        <td style="white-space: nowrap;">
                                            @if ($item->status == '0')
                                                Belum Konfirmasi
                                            @elseif($item->status == '1')
                                                Sudah Upload Bukti Bayar
                                            @elseif($item->status == '2')
                                                Sudah Dikonfirmasi
                                            @endif
                                        </td>
                                        <td style="white-space: nowrap;">Rp {{ number_format($item->biaya, 2, ',', '.') }}</td>
                                        <th width="5%">
                                            @if ($item->bukti_bayar != null)
                                                <a href="{{ asset('bukti_bayar') }}/{{ $item->bukti_bayar }}">
                                                    <i style="font-size: 1.5rem;" class="text-info bi bi-file-earmark-text"></i>
                                                </a>
                                            @endif
                                        </th>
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
    <script src="https://cdn.datatables.net/fixedcolumns/4.2.2/js/dataTables.fixedColumns.min.js"></script>
    <script>
        $("#myTable").DataTable({
            "ordering": false,
            scrollX: true,
            scrollCollapse: true,
        })
    </script>
@endpush
