@extends('backend.app')

@push('style')
    <style>
        .rpl-kelengkapan .nav-tabs { gap: .25rem; flex-wrap: wrap; }
        .rpl-kelengkapan .form-control { height: auto; min-height: 2.5rem; }
        .rpl-kelengkapan .nav-tabs .active { font-weight: 700; }
        .rpl-kelengkapan details { border: 1px solid #e2e7f0; border-radius: .5rem; margin-bottom: .65rem; padding: .75rem; }
        .rpl-kelengkapan summary { cursor: pointer; font-weight: 700; }
        .rpl-kelengkapan .form-group label { font-weight: 600; }
        .rpl-kelengkapan .document-list li + li { margin-top: .5rem; }
        .rpl-kelengkapan small { color: #495770; }
    </style>
@endpush

@section('content')
    <div class="row rpl-kelengkapan" style="margin-top: -200px;">
        <div class="col-12">
            <h3 class="font-weight-bold text-white">Kelengkapan Data RPL</h3>
            <div class="card shadow-sm mt-4">
                <div class="card-body">
                    @if (!$catar)
                        <p class="mb-0">Data pendaftaran belum tersedia untuk akun ini.</p>
                    @else
                        @php
                            $review = auth()->id() != $catar->user_id;
                            $partials = ['home' => 'biodata', 'profile' => 'pendidikan', 'contact' => 'dokumen'];
                        @endphp
                        <p class="mb-2"><strong>{{ $participant->name }}</strong> · {{ $catar->no_pendaftaran }}</p>
                        <p class="mb-3">Sarjana Terapan Teknologi Rekayasa Bandar Udara (TRBU)</p>
                        @if ($review)
                            <p><a href="{{ url('verifikasi-berkas/' . $catar->id) }}">Kembali ke verifikasi berkas</a></p>
                        @endif
                        @if (session('kelengkapan_status'))
                            <div class="alert alert-success" role="status">{{ session('kelengkapan_status') }}</div>
                        @endif
                        @if ($errors->any())
                            <div class="alert alert-danger" role="alert">
                                <p>Periksa isian berikut. Pilih kembali berkas unggahan jika diperlukan.</p>
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach
                                </ul>
                            </div>
                        @endif
                        @if ($catar->status_berkas === 'Berkas Ditolak')
                            <div class="alert alert-warning">
                                <p>Catatan perbaikan: {{ $catar->alasan_ditolak }}</p>
                                @unless ($review)<a href="{{ url('verifikasi-berkas-ulang') }}">Minta tinjau ulang setelah memperbaiki data</a>@endunless
                            </div>
                        @elseif (in_array($catar->status_berkas, ['Lolos Berkas', 'Minta Tinjau Ulang'], true))
                            <p class="alert alert-info" role="status">{{ $catar->status_berkas }}</p>
                        @endif
                        @unless ($editable)
                            <p class="text-muted">Akses lihat saja.</p>
                        @endunless
                        <nav class="nav nav-tabs mb-4" aria-label="Bagian kelengkapan data">
                            @foreach ($tabs as $key => $label)
                                <a class="nav-link {{ $tab === $key ? 'active' : '' }}"
                                    href="{{ $review ? route('rpl.kelengkapan.review', [$catar, 'p' => $key]) : route('rpl.kelengkapan', ['p' => $key]) }}"
                                    @if ($tab === $key) aria-current="page" @endif>{{ $label }}</a>
                            @endforeach
                        </nav>
                        <form method="post" action="{{ route('rpl.kelengkapan.save', [$catar, $tab]) }}" enctype="multipart/form-data">
                            @csrf
                            <fieldset @unless ($editable) disabled @endunless>
                                @include('backend.catar.' . $partials[$tab])
                                @if ($editable)
                                    <button type="submit" class="btn btn-primary mt-3">Simpan {{ $tabs[$tab] }}</button>
                                @endif
                            </fieldset>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
