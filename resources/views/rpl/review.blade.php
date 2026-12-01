@extends('rpl.layout')
@section('title', $application->number())

@section('content')
<div class="shell page">
    <a href="{{ route('rpl.dashboard') }}">← Pengelolaan permohonan</a>
    <h1>{{ $application->number() }} · {{ $application->user->name }}</h1>
    <p>{{ \App\Models\RplApplication::LABELS[$application->status] }}</p>
    @if (auth()->user()->canAdministerRpl())
        <div class="actions">
            <a class="button" href="{{ route('rpl.assisted.dashboard', $application) }}">Buka dasbor pemohon</a>
            <a href="{{ route('rpl.payment', $application) }}">Kelola pembayaran</a>
        </div>
    @endif
    <section class="card">
        <h2>Pembayaran dan jadwal asesmen</h2>
        <p>Pembayaran: {{ $application->paymentStatus() }}</p>
        @if ($application->assessment_at)
            <p>{{ $application->assessment_at }} WIB · {{ $application->assessment_location }}</p>
        @endif
    </section>
    <section class="card">
        <h2>Data pemohon dan berkas</h2>
        <dl class="grid">
            <div><dt>Email</dt><dd>{{ $application->user->email }}</dd></div>
            @foreach ([
                'nik' => 'NIK', 'phone' => 'Nomor ponsel', 'home_phone' => 'Telepon rumah', 'work_phone' => 'Telepon kantor', 'birthplace' => 'Tempat lahir', 'birthdate' => 'Tanggal lahir',
                'gender' => 'Jenis kelamin', 'marital_status' => 'Status perkawinan', 'nationality' => 'Kebangsaan',
                'address' => 'Alamat', 'postal_code' => 'Kode pos', 'institution' => 'Perguruan tinggi',
                'origin_name' => 'Program studi asal', 'student_number' => 'NIM', 'graduation_year' => 'Tahun lulus',
                'diploma_number' => 'Nomor ijazah', 'gpa' => 'IPK terakhir', 'completed_credits' => 'SKS ditempuh',
                'employer' => 'Instansi kerja', 'position' => 'Jabatan', 'months' => 'Pengalaman (bulan)', 'experience' => 'Ringkasan pengalaman',
            ] as $key => $label)
                @if (isset($application->details[$key]))
                    <div><dt>{{ $label }}</dt><dd>{{ $application->details[$key] }}</dd></div>
                @endif
            @endforeach
        </dl>
        <ul>
            @foreach ($application->documents ?? [] as $key => $path)
                <li><a href="{{ route('rpl.download', [$application, $key]) }}">{{ \App\Models\RplApplication::documentLabel($key) }}</a></li>
            @endforeach
        </ul>
    </section>

    @if (!empty($application->details['cv']) || !empty($application->details['evidence_index']))
        <section class="card">
            <h2>Daftar riwayat hidup dan bukti FED</h2>
            <dl class="grid">
                @foreach (\App\Support\RplApplicantForms::CV as $key => [$label])
                    @if (!empty($application->details['cv'][$key]))
                        <div><dt>{{ $label }}</dt><dd class="multiline">{{ $application->details['cv'][$key] }}</dd></div>
                    @endif
                @endforeach
            </dl>
            @if (!empty($application->details['evidence_index']))
                <h3>Daftar bukti</h3>
                <p class="multiline">{{ $application->details['evidence_index'] }}</p>
            @endif
        </section>
    @endif
    <section class="card">
        <h2>Mata kuliah yang diajukan</h2>
        @forelse (($application->details['claims'] ?? []) as $code => $claim)
            <details class="course">
                <summary>{{ $code }} · {{ $courses[$code]['name'] }}</summary>
                @if ($claim['mechanism'] === 'transfer')
                    <p>Transfer kredit · {{ $claim['origin'] }}</p>
                @else
                    <p>Perolehan kredit · Evaluasi diri</p>
                    <ol>
                        @foreach ($claim['ratings'] as $index => $rating)
                            <li>{{ $courses[$code]['indicators'][$index] }} <strong>{{ $rating['rating'] }}</strong> · {{ $rating['evidence'] ?? 'Tanpa kode bukti' }}
                            @if (!empty($rating['note']))<p>{{ $rating['note'] }}</p>@endif
                            </li>
                        @endforeach
                    </ol>
                @endif
            </details>
        @empty
            <p>Belum ada mata kuliah yang diajukan.</p>
        @endforelse
    </section>

    @if ($application->assessment)
        <section class="card">
            <h2>Rekomendasi asesor · {{ $application->assessment['credits'] }} SKS</h2>
            @include('rpl.results')
        </section>
    @endif

    @if ($actions)
        <section class="card">
            <h2>Catat tahapan</h2>
            <form class="stack" method="post" action="{{ route('rpl.review.update', $application) }}">
                @csrf
                @if (isset($actions['plenary']))
                    <p>Nilai kesetaraan capaian pembelajaran berdasarkan RPS resmi. Catat metode dan hasil asesmen lanjutan bila dilakukan.</p>
                    @foreach ($application->details['claims'] as $code => $claim)
                        <fieldset>
                            <legend>{{ $code }} · {{ $courses[$code]['name'] }}</legend>
                            @if ($claim['mechanism'] === 'acquisition')
                                <p>Nilai setiap indikator berdasarkan Valid, Autentik, Terkini, dan Memadai (VATM).</p>
                                @foreach ($courses[$code]['indicators'] as $index => $indicator)
                                    <p>{{ $indicator }}</p>
                                    <div class="grid fields">
                                        @foreach (['V' => 'Valid', 'A' => 'Autentik', 'T' => 'Terkini', 'M' => 'Memadai'] as $key => $label)
                                            <label>{{ $label }}
                                                <select name="results[{{ $code }}][vatm][{{ $index }}][{{ $key }}]" required>
                                                    <option value="">Pilih</option>
                                                    <option value="yes" @if(old("results.$code.vatm.$index.$key") === 'yes') selected @endif>Memenuhi</option>
                                                    <option value="no" @if(old("results.$code.vatm.$index.$key") === 'no') selected @endif>Belum memenuhi</option>
                                                </select>
                                            </label>
                                        @endforeach
                                    </div>
                                @endforeach
                            @endif
                            <div class="grid fields">
                                <label>Rekomendasi
                                    <select name="results[{{ $code }}][recognized]" required>
                                        <option value="">Pilih</option>
                                        <option value="yes" @if(old("results.$code.recognized") === 'yes') selected @endif>Diakui</option>
                                        <option value="no" @if(old("results.$code.recognized") === 'no') selected @endif>Tidak diakui</option>
                                    </select>
                                </label>
                                <label>Nilai akademik jika diakui<input name="results[{{ $code }}][grade]" maxlength="12" value="{{ old("results.$code.grade") }}"></label>
                                <label class="full">Dasar rekomendasi<textarea name="results[{{ $code }}][note]" maxlength="1000" required>{{ old("results.$code.note") }}</textarea></label>
                            </div>
                        </fieldset>
                    @endforeach
                @endif

                @if (isset($actions['assessment']) && $application->status === 'submitted')
                    <label>Asesor untuk permohonan yang lolos verifikasi
                        <select name="assessor_id">
                            <option value="">Pilih asesor</option>
                            @foreach ($assessors as $assessor)
                                <option value="{{ $assessor->id }}" @if((string) old('assessor_id') === (string) $assessor->id) selected @endif>{{ $assessor->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="grid fields">
                        <label>Jadwal asesmen (WIB)<input type="datetime-local" name="assessment_at" value="{{ old('assessment_at') }}"></label>
                        <label>Lokasi atau ruang asesmen<input name="assessment_location" maxlength="255" value="{{ old('assessment_location') }}"></label>
                    </div>
                @endif
                @php
                    $label = [
                        'submitted' => 'Catatan verifikasi atau alasan perbaikan',
                        'assessment' => 'Ringkasan asesmen',
                        'plenary' => 'Nomor berita acara pleno dan catatan',
                        'objection' => 'Catatan peninjauan keberatan',
                        'committee' => 'Nomor persetujuan Komite dan catatan',
                        'director' => 'Nomor dan tanggal SK Direktur',
                    ][$application->status];
                @endphp
                <label>{{ $label }}<textarea name="note" maxlength="3000" required>{{ old('note') }}</textarea></label>
                <div class="actions">
                    @foreach ($actions as $status => $action)
                        <button name="status" value="{{ $status }}">{{ $action }}</button>
                    @endforeach
                </div>
            </form>
        </section>
    @endif

    <section class="card">
        <h2>Riwayat tahapan</h2>
        <ol class="history">
            @foreach (array_reverse($application->history ?? []) as $event)
                <li><strong>{{ \App\Models\RplApplication::LABELS[$event['status']] }}</strong> · {{ $event['at'] }} · {{ $actors[$event['actor']] ?? 'Akun #' . $event['actor'] }}
                    @if ($event['note'])<p>{{ $event['note'] }}</p>@endif
                </li>
            @endforeach
        </ol>
    </section>
</div>
@endsection
