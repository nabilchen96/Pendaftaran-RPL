@extends('rpl.layout')
@section('title', 'Dasbor pemohon')

@section('content')
<div class="shell page">
    <p class="eyebrow">{{ $application->number() }}</p>
    @if ($assisted)
        <a href="{{ route('rpl.review', $application) }}">← Rincian pengelolaan</a>
        <h1>Permohonan RPL {{ $application->user->name }}</h1>
        <p class="notice">Anda bertindak atas nama pemohon ini.</p>
    @else
        <h1>Permohonan RPL Anda</h1>
    @endif
    <section class="card">
        <h2>{{ \App\Models\RplApplication::LABELS[$application->status] }}</h2>
        @if ($application->status === 'draft')
            <p>Lengkapi formulir, pilih mata kuliah, dan siapkan dokumen pendukung sebelum mengirim.</p>
        @elseif ($application->status === 'revision')
            <p>{{ collect($application->history)->last()['note'] }}</p>
        @endif
        @if ($application->status === 'draft' && !\App\Models\RplApplication::registrationOpen())
            <p>Pendaftaran RPL sedang ditutup.</p>
        @elseif (in_array($application->status, ['draft', 'revision'], true))
            <a class="button" href="{{ $assisted ? route('rpl.assisted.edit', $application) : route('rpl.edit') }}">{{ $application->status === 'draft' ? 'Isi formulir' : 'Perbaiki permohonan' }}</a>
        @endif
    </section>

    <section class="card" id="pembayaran" tabindex="-1">
        <h2>Pembayaran pendaftaran</h2>
        @include('rpl.payment-summary')
    </section>

    @if ($application->assessment_at)
        <section class="card">
            <h2>Jadwal asesmen Anda</h2>
            <p>{{ $application->assessment_at }} WIB · {{ $application->assessment_location }}</p>
        </section>
    @endif

    @if ($application->documents)
        <section class="card">
            <h2>Berkas yang dikirim</h2>
            <ul>
                @foreach ($application->documents as $key => $path)
                    <li><a href="{{ route('rpl.download', [$application, $key]) }}">{{ \App\Models\RplApplication::documentLabel($key) }}</a></li>
                @endforeach
            </ul>
        </section>
    @endif

    @if (in_array($application->status, ['participant', 'committee', 'director', 'published'], true))
        <section class="card">
            <h2>{{ $application->status === 'published' ? 'Hasil akhir rekognisi' : 'Hasil pleno' }}</h2>
            @if ($application->status === 'published')
                <p>Penetapan Direktur: {{ collect($application->history)->last()['note'] }}</p>
            @endif
            <p>Beban kurikulum tersisa: {{ 148 - $application->assessment['credits'] }} SKS.</p>
            <p>Total pengakuan: <strong>{{ $application->assessment['credits'] }} SKS</strong></p>
            @include('rpl.results')
        </section>
    @endif

    @if ($application->status === 'participant')
        <section class="card">
            <h2>Persetujuan atau keberatan hasil asesmen</h2>
            <p>Setujui hasil untuk diteruskan ke Komite RPL, atau sampaikan keberatan untuk ditinjau.</p>
            <form class="stack" method="post" action="{{ $assisted ? route('rpl.assisted.respond', $application) : route('rpl.respond') }}" enctype="multipart/form-data">
                @csrf
                <label>Mata kuliah atau aspek yang dimohonkan klarifikasi (jika keberatan)
                    <input name="scope" maxlength="500" value="{{ old('scope') }}">
                </label>
                <label>Alasan keberatan<textarea name="note" maxlength="3000">{{ old('note') }}</textarea></label>
                <label>Bukti tambahan untuk keberatan (opsional, PDF maksimal 10 MB)<input type="file" name="evidence" accept=".pdf"></label>
                <label class="check"><input type="checkbox" name="acknowledge" value="1" required> Saya memahami bahwa hasil pleno masih berupa rekomendasi yang memerlukan persetujuan Komite RPL dan penetapan Direktur.</label>
                <div class="actions">
                    <button name="decision" value="committee">Setujui hasil</button>
                    <button name="decision" value="objection" class="secondary">Ajukan keberatan</button>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
