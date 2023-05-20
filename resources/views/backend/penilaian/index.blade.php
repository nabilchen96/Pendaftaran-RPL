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
                    <h3 class="font-weight-bold text-white">Input Nilai</h3>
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
                                <a href="{{ url('penilaian') }}?p={{ $item->jadwal_id }}"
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
                                    <th class="bg-dark text-white">No. Daftar</th>
                                    <th class="bg-dark text-white">Nama</th>
                                    <th class="bg-dark text-white">Prodi Pilihan</th>
                                    <th class="bg-dark text-white">Nilai</th>
                                    <th class="bg-dark text-white">Status</th>
                                    <th class="bg-dark text-white"></th>
                                    {{-- <th class="bg-dark text-white">Pembayaran</th> --}}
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
                                        <td style="white-space: nowrap;">{{ $item->nama_prodi }}</td>
                                        <td>
                                            <?php 
                                                $nilai = DB::table('penilaians')
                                                            ->where('catar_id', $item->id)
                                                            ->where('tahapan_id', $item->tahapan_id)
                                                            ->first();

                                                            // dd($nilai->nilai);
                                            ?>
                                           {{ @$nilai->nilai }}
                                        </td>
                                        <td>{{ @$nilai->is_passed }}</td>
                                        <td>
                                            <a data-toggle="modal" data-target="#modal" data-bs-id_catar="{{ $item->id }}"
                                                data-bs-name="{{ $item->name }}" data-bs-prodi="{{ $item->nama_prodi }}"
                                                data-bs-no_daftar="{{ $item->no_pendaftaran }}"
                                                data-bs-jadwal="{{ $item->jadwal }}" data-bs-nilai="{{ @$nilai->nilai }}"
                                                data-bs-is_passed="{{ @$nilai->is_passed }}"
                                                data-bs-tahapan_id="{{ $item->tahapan_id }}" href="javascript:void(0)">
                                                <i style="font-size: 1.5rem;" class="text-success bi bi-grid"></i>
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
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form">
                    <div class="modal-header p-3">
                        <h5 class="modal-title" id="exampleModalLabel">Form Penilaian</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id_catar" id="id_catar">
                        <input type="hidden" name="tahapan_id" id="tahapan_id">
                        <div class="form-group">
                            <label>No. Daftar</label>
                            <input id="no_daftar" type="text" class="form-control form-control-sm" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nama</label>
                            <input id="name" type="text" class="form-control form-control-sm" readonly>
                        </div>
                        <div class="form-group">
                            <label>Prodi Pilihan</label>
                            <input id="prodi" type="text" class="form-control form-control-sm" readonly>
                        </div>
                        <div class="form-group">
                            <label>Tahapan Seleksi</label>
                            <input id="jadwal" type="text" class="form-control form-control-sm" readonly>
                        </div>
                        <div class="form-group">
                            <label>Nilai</label>
                            <input id="nilai" type="number" class="form-control form-control-sm" name="nilai">
                        </div>
                        <div class="form-group">
                            <label>Status</label>
                            <select name="is_passed" id="is_passed" class="form-control">
                                <option>Lulus</option>
                                <option>Tidak Lulus</option>
                            </select>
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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            getData()
        })

        function getData() {
            $("#myTable").DataTable({
                "ordering": false,
            })
        }

        $('#modal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget) // Button that triggered the modal
            var recipient = button.data('bs-id_catar') // Extract info from data-* attributes

            document.getElementById("form").reset();
            // document.getElementById('id').value = ''
            $('.error').empty();

            if (recipient) {
                var modal = $(this)
                modal.find('#id_catar').val(button.data('bs-id_catar'))
                modal.find('#tahapan_id').val(button.data('bs-tahapan_id'))
                modal.find('#no_daftar').val(button.data('bs-no_daftar'))
                modal.find('#name').val(button.data('bs-name'))
                modal.find('#prodi').val(button.data('bs-prodi'))
                modal.find('#jadwal').val(button.data('bs-jadwal'))
                modal.find('#nilai').val(button.data('bs-nilai'))
                modal.find('#is_passed').val(button.data('bs-is_passed'))
            }
        })

        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                    method: 'post',
                    url: '/store-penilaian',
                    data: formData,
                })
                .then(function(res) {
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
                .catch(function(res) {
                    document.getElementById("tombol_kirim").disabled = false;
                    //handle error
                    console.log(res);
                });
        }
    </script>
@endpush
