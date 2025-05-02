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
            <div class="card shadow w-100">
                <div class="card-body">

                    <!-- @if ($pembayaran > 0) -->
                        <!-- <h4 class="mb-3">Info Pembayaran!</h4>
                        <div class="alert alert-warning alert-has-icon">
                            <div class="alert-body">
                                Mohon Maaf!, Untuk melakukan pengisian data, silahkan melakukan pembayaran terlebih
                                dahulu.
                            </div>
                        </div> -->
                    <!-- @else -->
                    <!-- @endif -->
                        <br>
                        <?php $p = @$_GET['p']; ?>

                        @if ($data->status_berkas == 'Lolos Berkas')
                            <div class="alert alert-warning alert-has-icon">
                                <div class="alert-body">
                                    Selamat!. Anda lolos seleksi dokumen, anda dapat mengikuti tahapan seleksi selanjutnya
                                </div>
                            </div>
                        @elseif($data->status_berkas == 'Berkas Ditolak')
                            <div class="alert alert-warning alert-has-icon">
                                <div class="alert-body">
                                    Mohon Maaf!. Data dan dokumen anda ditolak karena {{ $data->alasan_ditolak }}. 
                                    Anda dapat memperbaiki berkas selama tahapan seleksi berkas masih aktif. Setelah data dan berkas diperbaiki silahkan klik link di bawah ini
                                    untuk meminta peninjauan ulang.
                                    <br>
                                </div>
                                <a href="{{ url('verifikasi-berkas-ulang') }}">Minta Tinjau Ulang</a>
                            </div>
                        @elseif($data->status_berkas == 'Minta Tinjau Ulang')
                            <div class="alert alert-warning alert-has-icon">
                                <div class="alert-body">
                                    Data dan dokumen anda sedang dalam peninjauan ulang. Harap menunggu verifikasi ulang oleh panitia
                                </div>
                            </div>
                        @endif


                        <ul class="nav nav-tabs" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('catar') }}?p=home" class="nav-link <?php echo $p == '' || $p == 'home' ? 'active' : ''; ?>">Biodata</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('catar') }}?p=profile" class="nav-link <?php echo $p == 'profile' ? 'active' : ''; ?>">Pendidikan</a>
                            </li>
                            <li class="nav-item" role="presentation">
                                <a href="{{ url('catar') }}?p=contact" class="nav-link <?php echo $p == 'contact' ? 'active' : ''; ?>">Dokumen</a>
                            </li>
                        </ul>

                        <div class="tab-content p-1" style="border: none;" id="myTabContent">

                            @if ($p == '' || $p == 'home')
                                <div class="tab-pane fade <?php echo $p == '' || $p == 'home' ? 'show active' : ''; ?>" id="home" role="tabpanel"
                                    aria-labelledby="home-tab">
                                    @include('backend.catar.biodata')
                                </div>
                            @elseif($p == 'profile')
                                <div class="tab-pane fade <?php echo $p == 'profile' ? 'show active' : ''; ?>" id="profile" role="tabpanel"
                                    aria-labelledby="profile-tab">
                                    @include('backend.catar.pendidikan')
                                </div>
                            @elseif($p == 'contact')
                                <div class="tab-pane fade <?php echo $p == 'contact' ? 'show active' : ''; ?>" id="contact" role="tabpanel"
                                    aria-labelledby="contact-tab">
                                    @include('backend.catar.dokumen')
                                </div>
                            @endif

                        </div>
                    
                </div>
            </div>
        </div>
    </div>
@endsection
