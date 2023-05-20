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
                    <h3 class="font-weight-bold text-white">Data Seleksi</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-4">
            <div class="card shadow w-100">
                <div class="card-body">
                    <?php $p = @$_GET['p'] ? $_GET['p'] : @$data[0]->jadwal_id; ?>
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        @foreach ($data as $k => $item)
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('seleksi') }}?p={{ $item->jadwal_id }}"
                                    class="nav-link <?php echo $p == '' . $item->jadwal_id . '' ? 'active' : ''; ?>">
                                    {{ $item->jadwal }}
                                </a>
                            </li>
                        @endforeach
                    </ul>

                    <div class="table-responsive mt-4">
                        <table id="myTable" class="table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white" width="5%">No</th>
                                    <th class="bg-dark text-white">Foto</th>
                                    <th class="bg-dark text-white">No. Daftar</th>
                                    <th class="bg-dark text-white">Nama</th>
                                    <th class="bg-dark text-white">Email</th>
                                    <th class="bg-dark text-white">Prodi Pilihan</th>
                                    {{-- <th class="bg-dark text-white">Pembayaran</th> --}}
                                </tr>
                            </thead>
                            <tbody>
                                @foreach (@$catar as $k => $item)
                                    <tr>
                                        <td class="bg-info text-white">{{ $k + 1 }}</td>
                                        <td class="bg-info text-white">
                                            @if ($item->foto)
                                            
                                                <img src="/foto/{{ $item->foto }}">
                                            @else
                                                <img src="/foto/noimage.png">
                                            @endif
                                        </td>
                                        <td class="bg-info text-white">{{ $item->no_pendaftaran }}</td>
                                        <td class="bg-info text-white" style="white-space: nowrap">
                                            {{ $item->name }}
                                        </td>
                                        <td>{{ $item->email }}</td>
                                        <td style="white-space: nowrap;">{{ $item->nama_prodi }}</td>
                                        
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
