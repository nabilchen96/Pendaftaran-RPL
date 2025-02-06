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
                <h3 class="font-weight-bold text-white">Data Jadwal</h3>
            </div>
        </div>
    </div>
</div>
<div class="row">
    <div class="col-12 mt-4">
        <div class="card shadow w-100">
            <div class="card-body">
                <button type="button" class="btn btn-primary btn-sm mb-4" data-toggle="modal" data-target="#modal">
                    Tambah
                </button>
                <ul class="nav nav-tabs" id="myTab" role="tablist">
                    @php
                        $gelombang = DB::table('gelombangs')
                            ->join('tahun_akademiks', 'tahun_akademiks.id', '=', 'gelombangs.tahun_akademik_id')
                            ->select(
                            'gelombangs.*')
                            ->where('tahun_akademiks.status', 'Aktif')
                            ->get();
                    @endphp
                    @foreach ($gelombang as $k => $i)
                        <li class="nav-item" role="presentation">
                            <a href="{{ url('jadwal') }}?id_gelombang={{ $i->id }}" class="nav-link 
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
                                <th class="bg-dark text-white" width="5%"></th>
                                <th class="bg-dark text-white" width="5%"></th>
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
                                    <td>

                                    </td>
                                    <td>
                                        <a href="javascript:void(0)" onclick="hapusData('{{ $item->id }}')">
                                            <i style="font-size: 1.5rem;" class="text-danger bi bi-trash"></i>
                                        </a>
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
                    <h5 class="modal-title" id="exampleModalLabel">Form Jadwal</h5>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="form-group">
                        <label for="exampleInputEmail1">Jadwal</label>
                        <input name="jadwal" id="jadwal" type="text" placeholder="jadwal"
                            class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Tahap</label>
                        <select name="gelombang_id" id="gelombang_id" class="form-control" required>
                            <option value="">Pilih Tahap</option>
                            @foreach ($gelombang as $item)
                                <option value="{{ $item->id }}">{{ $item->gelombang }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Kategori</label>
                        <select name="kategori" id="kategori" class="form-control" required>
                            <option>Pengumuman</option>
                            <option>Seleksi</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Tanggal Mulai</label>
                        <input name="tanggal_mulai" id="tanggal_mulai" type="date" placeholder="tanggal_mulai"
                            class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">tanggal_selesai</label>
                        <input name="tanggal_selesai" id="tanggal_selesai" type="date" placeholder="tanggal_selesai"
                            class="form-control form-control-sm" required>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputPassword1">Keterangan</label>
                        <textarea name="keterangan" id="keterangan" cols="30" rows="5"
                            placeholder="keterangan: persyaratan, biaya, dan keterangan lainnya"
                            class="form-control"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="exampleInputEmail1">Biaya (*Isi 0 jika tidak ada biaya)</label>
                        <input name="biaya" id="biaya" type="number" placeholder="Biaya"
                            class="form-control form-control-sm" required>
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
                "ordering": false,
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
                modal.find('#jadwal').val(button.data('bs-jadwal'))
                modal.find('#tanggal_mulai').val(button.data('bs-tanggal_mulai'))
                modal.find('#tanggal_selesai').val(button.data('bs-tanggal_selesai'))
                modal.find('#keterangan').val(button.data('bs-keterangan'))
                modal.find('#biaya').val(button.data('bs-biaya'))
                modal.find('#gelombang_id').val(button.data('bs-gelombang_id'))
                modal.find('#kategori').val(button.data('bs-kategori'))
            }
        })

        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                method: 'post',
                url: formData.get('id') == '' ? '/store-jadwal' : '/update-jadwal',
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

                        console.log('error');
                    }

                    document.getElementById("tombol_kirim").disabled = false;
                })
                .catch(function (res) {
                    document.getElementById("tombol_kirim").disabled = false;
                    //handle error
                    console.log(res);
                });
        }

        hapusData = (id) => {
            Swal.fire({
                title: "Yakin hapus data?",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                confirmButtonText: 'Ya',
                cancelButtonColor: '#3085d6',
                cancelButtonText: "Batal"

            }).then((result) => {

                if (result.value) {
                    axios.post('/delete-jadwal', {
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

                                location.reload();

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