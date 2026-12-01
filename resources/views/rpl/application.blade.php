@extends('rpl.layout')
@section('title', 'Formulir permohonan')

@section('content')
@php
    $details = $application->details ?? [];
    $claims = $details['claims'] ?? [];
    $selections = old('courses', array_map(function ($claim) { return $claim['mechanism']; }, $claims));
    $semesters = collect($courses)->groupBy(function ($course, $code) {
        return (int) substr($code, 6, 1);
    }, true);
@endphp
<div class="shell page">
    <a href="{{ $assisted ? route('rpl.assisted.dashboard', $application) : route('rpl.dashboard') }}">← Dasbor pemohon</a>
    <header class="application-heading">
        <p class="eyebrow">Formulir Aplikasi (F02)</p>
        <h1>Formulir Pendaftaran RPL Tipe A</h1>
        <p>Sarjana Terapan Teknologi Rekayasa Bandar Udara · {{ $application->number() }}</p>
    </header>
    @if ($assisted)<p class="notice">Anda mengisi formulir atas nama {{ $application->user->name }}.</p>@endif
    <form method="post" action="{{ $assisted ? route('rpl.assisted.submit', $application) : route('rpl.submit') }}" enctype="multipart/form-data" class="stack application-form">
        @csrf
        <section class="card">
            <h2>Identitas pemohon</h2>
            <div class="grid fields">
                <label>Nama lengkap<input value="{{ $application->user->name }}" readonly></label>
                <label>Email<input value="{{ $application->user->email }}" readonly></label>
                <label>NIK<input name="nik" inputmode="numeric" pattern="[0-9]{16}" maxlength="16" value="{{ old('nik', $details['nik'] ?? '') }}" required></label>
                <label>Nomor ponsel / WhatsApp<input type="tel" name="phone" maxlength="32" value="{{ old('phone', $details['phone'] ?? '') }}" required></label>
                <label>Tempat lahir<input name="birthplace" maxlength="120" value="{{ old('birthplace', $details['birthplace'] ?? '') }}" required></label>
                <label>Tanggal lahir<input type="date" name="birthdate" value="{{ old('birthdate', $details['birthdate'] ?? '') }}" required></label>
                @foreach (['gender' => ['Jenis kelamin', 'Laki-laki', 'Perempuan'], 'marital_status' => ['Status perkawinan', 'Lajang', 'Menikah', 'Pernah menikah']] as $key => $options)
                    <label>{{ array_shift($options) }}
                        <select name="{{ $key }}" required>
                            <option value="">Pilih</option>
                            @foreach ($options as $option)<option @if(old($key, $details[$key] ?? '') === $option) selected @endif>{{ $option }}</option>@endforeach
                        </select>
                    </label>
                @endforeach
                <label>Kebangsaan<input name="nationality" maxlength="100" value="{{ old('nationality', $details['nationality'] ?? '') }}" required></label>
                <label>Kode pos (opsional)<input name="postal_code" inputmode="numeric" pattern="[0-9]{5}" maxlength="5" value="{{ old('postal_code', $details['postal_code'] ?? '') }}"></label>
                <label>Telepon rumah (opsional)<input type="tel" name="home_phone" maxlength="32" value="{{ old('home_phone', $details['home_phone'] ?? '') }}"></label>
                <label>Telepon kantor (opsional)<input type="tel" name="work_phone" maxlength="32" value="{{ old('work_phone', $details['work_phone'] ?? '') }}"></label>
                <label class="full">Alamat domisili<textarea name="address" maxlength="1000" required>{{ old('address', $details['address'] ?? '') }}</textarea></label>
            </div>
        </section>
        <section class="card">
            <h2>Pendidikan dan pengalaman</h2>
            <div class="grid fields">
                <label>Kelompok pendidikan asal
                    <select name="origin" required>
                        <option value="">Pilih</option>
                        @foreach ($programs as $key => $program)
                            <option value="{{ $key }}" @if(old('origin', $details['origin'] ?? '') === $key) selected @endif>{{ $program }}</option>
                        @endforeach
                    </select>
                </label>
                <label>Perguruan tinggi asal<input name="institution" maxlength="200" value="{{ old('institution', $details['institution'] ?? '') }}" required></label>
                <label>Program studi sesuai ijazah<input name="origin_name" maxlength="150" value="{{ old('origin_name', $details['origin_name'] ?? '') }}" required></label>
                <label>Tahun lulus<input type="number" name="graduation_year" min="1950" max="{{ now()->year }}" value="{{ old('graduation_year', $details['graduation_year'] ?? '') }}" required></label>
                <label>NIM asal (opsional)<input name="student_number" maxlength="50" value="{{ old('student_number', $details['student_number'] ?? '') }}"></label>
                <label>Nomor ijazah (opsional)<input name="diploma_number" maxlength="100" value="{{ old('diploma_number', $details['diploma_number'] ?? '') }}"></label>
                <label>IPK terakhir (opsional)<input type="number" name="gpa" min="0" max="4" step="0.01" value="{{ old('gpa', $details['gpa'] ?? '') }}"></label>
                <label>SKS yang sudah ditempuh (opsional)<input type="number" name="completed_credits" min="0" step="1" value="{{ old('completed_credits', $details['completed_credits'] ?? '') }}"></label>
                <label>Instansi kerja (jika ada)<input name="employer" maxlength="180" value="{{ old('employer', $details['employer'] ?? '') }}"></label>
                <label>Jabatan (jika ada)<input name="position" maxlength="120" value="{{ old('position', $details['position'] ?? '') }}"></label>
                <label>Lama pengalaman relevan (bulan)<input type="number" name="months" min="0" max="900" value="{{ old('months', $details['months'] ?? '') }}"></label>
                <label class="full">Ringkasan pengalaman relevan<textarea name="experience" maxlength="3000">{{ old('experience', $details['experience'] ?? '') }}</textarea></label>
            </div>
            <p class="hint">Untuk lulusan D-III rumpun teknik, isi minimal 12 bulan pengalaman relevan dan unggah surat keterangan kerja.</p>
        </section>
        <section class="card">
            <h2>Mata kuliah dan evaluasi diri</h2>
            <p>Buka semester dan pilih Transfer Kredit atau Perolehan Kredit untuk mata kuliah yang diajukan. OJT memerlukan pemeriksaan khusus. Tugas Akhir tidak dapat diajukan.</p>
            <p class="hint">Untuk perolehan kredit, isi Formulir Evaluasi Diri (FED) dengan SB (Sangat Baik), B (Baik), atau TP (Tidak Pernah). Gunakan kode bukti yang tercantum dalam portofolio, misalnya B01. Indikator FED mengikuti dokumen orientasi TRBU dan perlu dicocokkan asesor dengan RPS resmi.</p>
            @foreach ($semesters as $semester => $semesterCourses)
                <details class="semester" @if($loop->first || array_intersect_key(array_filter((array) $selections), $semesterCourses->all())) open @endif>
                    <summary>Semester {{ $semester }}</summary>
                    @foreach ($semesterCourses as $code => $course)
                        @continue($code === '6TRBUA849')
                        @include('rpl.course-fields')
                    @endforeach
                </details>
            @endforeach
        </section>
        <section class="card">
            <h2>Daftar bukti FED</h2>
            <p>Wajib untuk perolehan kredit. Tulis satu bukti per baris agar asesor bisa menemukan dokumen dalam portofolio.</p>
            <label>Kode, dokumen, kompetensi, dan lokasi
                <textarea name="evidence_index" rows="5" maxlength="12000" placeholder="B01 | Sertifikat pelatihan | Pengukuran kelistrikan | Portofolio hlm. 2">{{ old('evidence_index', $details['evidence_index'] ?? '') }}</textarea>
            </label>
        </section>
        <section class="card">
            <h2>Daftar Riwayat Hidup (F07)</h2>
            <p>Identitas dan kontak diambil dari F02. Lengkapi riwayat yang relevan di bawah atau cantumkan dalam dokumen F07. Lampirkan F07 yang ditandatangani pada bagian dokumen pendukung.</p>
            <div class="grid fields">
                @foreach (\App\Support\RplApplicantForms::CV as $key => [$label, $limit])
                    @if ($limit >= 1000)
                        <label class="full">{{ $label }}<textarea name="cv[{{ $key }}]" maxlength="{{ $limit }}">{{ old("cv.$key", $details['cv'][$key] ?? '') }}</textarea></label>
                    @else
                        <label>{{ $label }}<input name="cv[{{ $key }}]" maxlength="{{ $limit }}" value="{{ old("cv.$key", $details['cv'][$key] ?? '') }}"></label>
                    @endif
                @endforeach
            </div>
        </section>
        <section class="card">
            <h2>Dokumen pendukung</h2>
            @include('rpl.payment-summary')
            @if (config('rpl.payment_instructions'))
                <p class="multiline">{{ config('rpl.payment_instructions') }}</p>
            @endif
            <p>Format PDF, JPG, atau PNG, maksimal 10 MB per berkas. Gabungkan beberapa bukti terkait dalam satu PDF.</p>
            <div class="grid fields">
                @foreach (\App\Models\RplApplication::DOCUMENTS as $key => $label)
                    @continue($key === 'payment' && $application->payment_verified_at)
                    <label>{{ $label }}
                        @if (isset($application->documents[$key]))<small>Sudah diunggah. Pilih berkas jika perlu diganti.</small>@endif
                        <input type="file" name="documents[{{ $key }}]" accept=".pdf,.jpg,.jpeg,.png">
                    </label>
                @endforeach
            </div>
        </section>
        <section class="card stack">
            <h2>Pernyataan dan pengiriman</h2>
            <label class="check"><input type="checkbox" name="declaration" value="1" required> Saya bertanggung jawab atas kebenaran data F02, FED, F07, dan bukti pendukung. Saya mengizinkan verifikasi kepada pihak terkait serta bersedia mengikuti klarifikasi, wawancara, demonstrasi, atau asesmen sesuai jadwal.</label>
            <label class="check"><input type="checkbox" name="finalize" value="1" required> Saya telah memeriksa isian dan siap mengirim permohonan ke Panitia RPL.</label>
            <button>Kirim permohonan</button>
        </section>
    </form>
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('[data-mechanism]').forEach((select) => {
        const sections = select.closest('details').querySelectorAll('[data-section]');
        const update = () => sections.forEach((section) => {
            section.hidden = section.dataset.section !== select.value;
            section.disabled = section.hidden;
        });
        select.addEventListener('change', update);
        update();
    });
</script>
@endpush
