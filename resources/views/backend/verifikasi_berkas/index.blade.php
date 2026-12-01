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

        /* Mengatur ukuran dan margin panah sorting di DataTables */
        table.dataTable thead .sorting::after,
        table.dataTable thead .sorting_asc::after,
        table.dataTable thead .sorting_desc::after {
            margin-bottom: 5px !important;
            content: "▲" !important;
            top: 7px !important;
        }

        table.dataTable thead .sorting::before,
        table.dataTable thead .sorting_asc::before,
        table.dataTable thead .sorting_desc::before {
            margin-top: -5px !important;
            content: "▼" !important;
            bottom: 7px !important;
        }

        .btn-secondary{
            background-color: #f6f8fa;
        }
        a{
            text-decoration: none !important;
        }
    </style>
@endpush
@section('content')
    <div class="row" style="margin-top: -200px;">
        <div class="col-md-12">
            <div class="row">
                <div class="col-12 col-xl-8 mb-xl-0">
                    <h3 class="font-weight-bold text-white">Verifikasi Berkas</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-4">
            <div class="card shadow w-100">
                <div class="card-body">
                    @php 
                        $p = @$_GET['p'];
                        $id_gelombang = @$_GET['id_gelombang']; 
                    @endphp
                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('verifikasi-berkas') }}?p=Belum Dicek&id_gelombang=0"
                                class="nav-link <?php echo $p == '' || $p == 'Belum Dicek' ? 'active' : ''; ?>">Belum
                                Dicek</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('verifikasi-berkas') }}?p=Lolos Berkas&id_gelombang=0"
                                class="nav-link <?php echo $p == 'Lolos Berkas' ? 'active' : ''; ?>">Lolos Berkas</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('verifikasi-berkas') }}?p=Berkas Ditolak&id_gelombang=0"
                                class="nav-link <?php echo $p == 'Berkas Ditolak' ? 'active' : ''; ?>">Berkas Ditolak</a>
                        </li>
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('verifikasi-berkas') }}?p=Minta Tinjau Ulang&id_gelombang=0"
                                class="nav-link <?php echo $p == 'Minta Tinjau Ulang' ? 'active' : ''; ?>">Minta Tinjau
                                Ulang</a>
                        </li>
                    </ul>
                    <div class="table-responsive mt-4">
                        @php
                            $gelombang = DB::table('gelombangs')
                                ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                                ->select('gelombangs.*')
                                ->where('tahun_akademiks.status', 'Aktif')
                                ->get();
                        @endphp

                        <a href="?p={{ Request('p') }}&id_gelombang=0">
                            <button class="btn btn-sm mb-4 {{ Request('id_gelombang') == 0 || Request('id_gelombang') === null ? 'btn-primary' : 'btn-secondary' }}"
                                style="border-radius: 5px !important;">
                                Semua
                            </button>
                        </a>

                        @foreach ($gelombang as $k => $i)
                            <a href="?p={{ Request('p') }}&id_gelombang={{ $i->id }}">
                                <button class="btn btn-sm mb-4 {{ Request('id_gelombang') == $i->id ? 'btn-primary' : 'btn-secondary' }}"
                                    style="border-radius: 5px !important;">
                                    {{ $i->gelombang }}
                                </button>
                            </a>
                        @endforeach
                        <table id="myTable" class="table table-striped" width="100%">
                            <thead>
                                <tr>
                                    <th class="bg-dark text-white" width="5%">No</th>
                                    <th class="bg-dark text-white">No. Daftar</th>
                                    <th class="bg-dark text-white">Nama</th>
                                    <th class="bg-dark text-white">Jenis Kelamin</th>
                                    <th class="bg-dark text-white">Email</th>
                                    <th class="bg-dark text-white">Tahap/Gelombang</th>
                                    <th class="bg-dark text-white">No Telp</th>
                                    <th class="bg-dark text-white">Prodi Pilihan</th>
                                    <th class="bg-dark text-white">Status Berkas</th>
                                    <th class="bg-dark text-white">Update Terakhir</th>
                                    <th class="bg-dark text-white">Bukti Bayar</th>
                                  <th class="bg-dark text-white">Data Belum Diisi</th>
                                    <th class="bg-dark text-white" width="5%">Edit</th>
                                    <th class="bg-dark text-white" width="5%"></th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($catar as $k => $item)
                                    <tr>
                                        <td class="bg-info text-white">{{ $k + 1 }}</td>
                                        <td class="bg-info text-white">{{ $item->no_pendaftaran }}</td>
                                        <td class="bg-info text-white" style="white-space: nowrap">
                                            {{ $item->name }}
                                        </td>
                                        <td>{{ $item->jenis_kelamin ?? '-' }}</td>
                                        <td>{{ $item->email }}</td>
                                        <td>{{ $item->gelombang }}</td>
                                        <td>{{ $item->no_hp }}</td>
                                        <td style="white-space: nowrap;">{{ $item->nama_prodi }}</td>
                                        <td>
                                            @if ($item->status_berkas == null)
                                                Belum Dicek
                                            @else
                                                {{ $item->status_berkas }}
                                            @endif
                                            @if ($item->alasan_ditolak != null)
                                                <br><br>
                                                <b style="white-space: nowrap;">Catatan Tambahan: </b>
                                                <p style="min-width: 200px; max-width: 500px">
                                                    {{ $item->alasan_ditolak }}
                                            @endif

                                        </td>
                                        <td style="white-space: nowrap;">
                                            {{ $item->updated_at }}
                                        </td>
                                        <td style="white-space: nowrap;" class="text-center">
                                            @if (@$item->bukti_bayar)
                                                <a href="{{ asset('bukti_bayar') }}/{{ $item->bukti_bayar }}">
                                                    <i style="font-size: 1.5rem;" class="text-info bi bi-file-earmark-text"></i>
                                                </a>
                                            @endif
                                        </td>
                                        <td style="white-space: nowrap">
                                            <ul>
                                                <li>
                                                    Biodata:
                                                    <span class="text-danger">
                                                        {{ $item->tempat_lahir != null ? '' : 'Tempat Lahir, ' }}
                                                        {{ $item->tanggal_lahir != null ? '' : 'Tanggal Lahir, ' }}
                                                        {{ $item->agama != null ? '' : 'Agama, ' }}
                                                        {{ $item->provinsi != null ? '' : 'Provinsi, ' }}
                                                        {{ $item->kota != null ? '' : 'Kota, ' }}
                                                        {{ $item->jalan != null ? '' : 'Nama Jalan, ' }}
                                                    </span>
                                                </li>
                                                <li>
                                                    Pendidikan:
                                                    <span class="text-danger">
                                                        {{ $item->asal_sekolah != null ? '' : 'Asal Sekolah, ' }}
                                                        {{ $item->kota_sekolah != null ? '' : 'Kota Sekolah, ' }}
                                                        {{ $item->asal_jurusan != null ? '' : 'Asal Jurusan, ' }}
                                                        {{ $item->tahun_lulus != null ? '' : 'Tahun Lulus, ' }}
                                                        {{ $item->nilai_ijazah_rapot != null ? '' : 'Nilai Ijazah Rapot, ' }}
                                                        {{ $item->alasan_memilih_prodi != null ? '' : 'Alasan Memilih Prodi, ' }}
                                                    </span>
                                                </li>
                                                <li>
                                                    Dokumen:
                                                    <span class="text-danger">
                                                        {{ $item->ijazah != null ? '' : 'Dok Ijazah, ' }}
                                                        {{ $item->ktp != null ? '' : 'Dok KTP, ' }}
                                                        {{ $item->sp_taruna != null ? '' : 'SP Taruna, ' }}
                                                        {{ $item->sp_menyetujui_hasil_sipencatar != null ? '' : 'SP Menyetujui Hasil Sipencatar, ' }}
                                                        {{ $item->sptjm_tidak_buta_warna != null ? '' : 'SPTJM Tidak Buta Warna, ' }}
                                                        {{ $item->foto != null ? '' : 'Foto, ' }}
                                                    </span>
                                                </li>
                                            </ul>
                                        </td>
                                        <td>
                                            <a href="{{ url('verifikasi-berkas') }}/{{ $item->id }}">
                                                <i style="font-size: 1.5rem;" class="text-success bi bi-folder-check"></i>
                                            </a>
                                        </td>
                                        <td>
                                            @if ($item->status_berkas == 'Lolos Berkas')
                                                <i style="font-size: 1.5rem; color: grey;"
                                                    class="bi bi-file-earmark-check-fill"></i>
                                            @else
                                                <a data-toggle="modal" data-target="#modal" data-bs-id='{{ $item->id }}'
                                                    href="javascript:void(0)">
                                                    <i style="font-size: 1.5rem;"
                                                        class="text-info bi bi-file-earmark-check-fill"></i>
                                                </a>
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
    </div>
    <!-- Modal -->
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form">
                    <div class="modal-header p-3">
                        <h5 class="modal-title m-2" id="exampleModalLabel">Verifikasi Data</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Status Verifikasi</label>
                            <select name="status_berkas" class="form-control" id="role" required>
                                <option>Lolos Berkas</option>
                                <option>Berkas Ditolak</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Status Verifikasi</label>
                            <textarea name="alasan_ditolak" placeholder="Alasan Ditolak, Diisi jika verifikasi ditolak"
                                id="alasan_ditolak" cols="30" rows="5" class="form-control"></textarea>
                        </div>
                    </div>
                    <div class="modal-footer p-3">
                        <button type="button" class="btn btn-danger btn-sm" data-dismiss="modal">Close</button>
                        <button id="tombol_kirim" class="btn btn-primary btn-sm">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
@push('script')
    <script src="https://cdn.datatables.net/fixedcolumns/4.2.2/js/dataTables.fixedColumns.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            getData()
        })

        function getData() {
            $("#myTable").DataTable({
                // "ordering": false,
                "ordering": true,
                scrollX: true,
                scrollCollapse: true,
            })
        }

        $('#modal').on('show.bs.modal', function (event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var recipient = button.data('bs-id') // Extract info from data-* attributes

            document.getElementById("form").reset();
            document.getElementById('id').value = ''
            $('.error').empty();

            if (recipient) {
                var modal = $(this)
                modal.find('#id').val(button.data('bs-id'))
            }
        })

        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                method: 'post',
                url: '/update-verifikasi-berkas',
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

                        location.replace("/verifikasi-berkas");

                    } else {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Gagal',
                            text: res.data.respon,
                            timer: 3000,
                            showConfirmButton: false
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