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
                    <h3 class="font-weight-bold text-white">Data Catar</h3>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-12 mt-4">
            @if ($data)
                <a class="btn btn-primary mb-3" href="{{ route('rpl.kelengkapan.review', $data->id) }}">Lihat Kelengkapan Data RPL</a>
            @endif
            <div class="card w-100">
                <div class="card-body">

                    @if ($pembayaran > 0)
                        <h4 class="mb-3">Info Pembayaran!</h4>
                        <div class="alert alert-warning alert-has-icon">
                            <div class="alert-body">
                                Mohon Maaf!, Untuk melakukan pengisian data, silahkan melakukan pembayaran terlebih
                                dahulu.
                            </div>
                        </div>
                    @else
                        <br>
                        <?php
                        $p = @$_GET['p'];
                        $id = intval(last(explode('/', request()->url())));
                        ?>

                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('verifikasi-berkas') }}/{{ $id }}?p=home"
                                    class="nav-link <?php echo $p == '' || $p == 'home' ? 'active' : ''; ?>">Biodata</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('verifikasi-berkas') }}/{{ $id }}?p=profile"
                                    class="nav-link <?php echo $p == 'profile' ? 'active' : ''; ?>">Pendidikan</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('verifikasi-berkas') }}/{{ $id }}?p=contact"
                                    class="nav-link <?php echo $p == 'contact' ? 'active' : ''; ?>">Dokumen</a>
                            </li>
                            @if (@$data->status_berkas == 'Lolos Berkas' || @$dokumen->status_berkas == 'Lolos Berkas')
                            @else   
                                <li class="nav-item" role="presentation">
                                    <button data-toggle="modal" data-target="#modal" class="nav-link">Verifikasi Data</button>
                                </li>
                            @endif
                        </ul>

                        <div class="tab-content p-1" style="border: none;" id="myTabContent">

                            @if ($p == '' || $p == 'home')
                                <div class="tab-pane fade <?php echo $p == '' || $p == 'home' ? 'show active' : ''; ?>" id="home" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    @include('backend.verifikasi_berkas.biodata')
                                </div>
                            @elseif($p == 'profile')
                                <div class="tab-pane fade <?php echo $p == 'profile' ? 'show active' : ''; ?>" id="profile" role="tabpanel"
                                    aria-labelledby="profile-tab">
                                    @include('backend.verifikasi_berkas.pendidikan')
                                </div>
                            @elseif($p == 'contact')
                                <div class="tab-pane fade <?php echo $p == 'contact' ? 'show active' : ''; ?>" id="contact" role="tabpanel"
                                    aria-labelledby="contact-tab">
                                    @include('backend.verifikasi_berkas.dokumen')
                                </div>
                            @endif
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="modal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <form id="form">
                    <div class="modal-header p-3">
                        <h5 class="modal-title m-2" id="exampleModalLabel">Verifikasi Data</h5>
                    </div>
                    <div class="modal-body">
                        <input type="hidden" name="id" id="id" value="{{ $id }}">
                        <div class="form-group">
                            <label for="exampleInputPassword1">Status Verifikasi</label>
                            <select name="status_berkas" class="form-control" id="role" required>
                                <option>Lolos Berkas</option>
                                <option>Berkas Ditolak</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="exampleInputPassword1">Status Verifikasi</label>
                            <textarea name="alasan_ditolak" placeholder="Alasan Ditolak, Diisi jika verifikasi ditolak" id="alasan_ditolak"
                                cols="30" rows="5" class="form-control"></textarea>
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
        $(document).ready(function() {

            var seleksi = document.getElementById("seleksi");
            var uiseleksi = document.getElementById("ui-seleksi");

            var elemenExample = document.querySelectorAll(".nav-item");
            var collapseExample = document.querySelectorAll(".collapse");

            // Hapus class "class1" dari setiap elemen
            elemenExample.forEach(function(elemen) {
                elemen.classList.remove("active");
            });

            collapseExample.forEach(function(elemen) {
                elemen.classList.remove("show");
            });

            seleksi.classList.add("active");
            uiseleksi.classList.add("show");
        })
    </script>
    <script>
        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                    method: 'post',
                    url: '/update-verifikasi-berkas',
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

                        location.replace("/verifikasi-berkas");

                    } else {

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
