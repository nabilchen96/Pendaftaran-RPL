@extends('backend.app')

@section('page-banner', '')

@push('style')
    <link rel="stylesheet" href="{{ asset('frontend/css/kelengkapan-rpl.css') }}">
@endpush

@section('content')
    <div class="rpl-kelengkapan">
        @php
            $review = $catar && auth()->id() != $catar->user_id;
            $canVerify = $review && in_array(auth()->user()->role, ['Admin', 'Panitia'], true)
                && $catar->status_berkas !== 'Lolos Berkas';
        @endphp
        <header class="rpl-heading">
            @if ($review)
                <a class="rpl-return" href="{{ url('/verifikasi-berkas') }}?id_gelombang=0">← Kembali ke verifikasi berkas</a>
            @endif
            <p class="rpl-program">Sarjana Terapan Teknologi Rekayasa Bandar Udara</p>
            <h1>Kelengkapan Data RPL</h1>
            @if ($catar)
                <p class="rpl-heading-meta">{{ $participant->name }} <span>Nomor pendaftaran {{ $catar->no_pendaftaran }}</span></p>
            @endif
            @if ($canVerify)
                <button type="button" class="btn btn-light rpl-verify-button" data-toggle="modal" data-target="#rpl-verification">Verifikasi berkas</button>
            @endif
        </header>

        @if (!$catar)
            <div class="rpl-panel">Data pendaftaran belum tersedia untuk akun ini.</div>
        @else
            @php
                $partials = ['home' => 'biodata', 'profile' => 'pendidikan', 'contact' => 'dokumen'];
                $icons = ['home' => 'icon-head', 'profile' => 'icon-book', 'contact' => 'icon-file'];
                $required = $kelengkapan->requiredDocuments();
                $uploaded = count(array_intersect($required, array_keys($documents)));
            @endphp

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

            <nav class="rpl-nav" aria-label="Bagian kelengkapan data">
                @foreach ($tabs as $key => $label)
                    <a href="{{ $review ? route('rpl.kelengkapan.detail', [$catar, 'p' => $key]) : route('rpl.kelengkapan', ['p' => $key]) }}"
                        @if ($tab === $key) aria-current="page" @endif>
                        <i class="{{ $icons[$key] }}" aria-hidden="true"></i>
                        <span>{{ $label }}</span>
                    </a>
                @endforeach
            </nav>

            <div class="rpl-content-grid">
                <section class="rpl-panel" aria-label="{{ $tabs[$tab] }}">
                    @unless ($editable)
                        <p class="rpl-readonly">Akses lihat saja.</p>
                    @endunless
                    <form method="post" action="{{ route('rpl.kelengkapan.save', [$catar, $tab]) }}" enctype="multipart/form-data">
                        @csrf
                        <fieldset @unless ($editable) disabled @endunless>
                            @include('backend.catar.' . $partials[$tab])
                            @if ($editable)
                                <div class="rpl-form-actions">
                                    <button type="submit" class="btn btn-primary">Simpan {{ $tabs[$tab] }}</button>
                                </div>
                            @endif
                        </fieldset>
                    </form>
                </section>

                <aside class="rpl-panel rpl-summary" aria-labelledby="rpl-summary-title">
                    <h2 id="rpl-summary-title">Kelengkapan berkas</h2>
                    <p><strong>{{ $uploaded }} dari {{ count($required) }}</strong> berkas wajib terunggah</p>
                    <progress value="{{ $uploaded }}" max="{{ count($required) }}" aria-label="Berkas wajib terunggah"></progress>
                    @if (!$kelengkapan->pendidikan)
                        <p class="rpl-summary-note">Simpan pilihan mata kuliah untuk melihat kebutuhan berkas sesuai jalur pengajuan.</p>
                    @endif
                    <ul class="rpl-summary-list">
                        @foreach ($required as $key)
                            <li>
                                <i class="{{ isset($documents[$key]) ? 'icon-circle-check' : 'icon-record' }}" aria-hidden="true"></i>
                                <span>{{ \App\Models\RplKelengkapan::DOCUMENTS[$key] }}
                                    <small>{{ isset($documents[$key]) ? 'Terunggah' : 'Belum diunggah' }}</small>
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </aside>
            </div>
        @endif
    </div>
    @if ($canVerify)
        @include('backend.verifikasi_berkas.form-rpl')
    @endif
@endsection
