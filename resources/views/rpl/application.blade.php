@extends('rpl.layout')
@section('title', 'Formulir permohonan')

@section('content')
@php
    $details = $application->details ?? [];
    $claims = $details['claims'] ?? [];
@endphp
<div class="shell page">
    <a href="{{ $assisted ? route('rpl.assisted.dashboard', $application) : route('rpl.dashboard') }}">← Dasbor pemohon</a>
    <h1>Formulir permohonan RPL</h1>
    @if ($assisted)<p class="notice">Anda mengisi formulir atas nama {{ $application->user->name }}.</p>@endif
    <p>Teknologi Rekayasa Bandar Udara · Sarjana Terapan · {{ $application->number() }}</p>
    <form method="post" action="{{ $assisted ? route('rpl.assisted.submit', $application) : route('rpl.submit') }}" enctype="multipart/form-data" class="stack">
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
                <label>Instansi kerja (jika ada)<input name="employer" maxlength="180" value="{{ old('employer', $details['employer'] ?? '') }}"></label>
                <label>Jabatan (jika ada)<input name="position" maxlength="120" value="{{ old('position', $details['position'] ?? '') }}"></label>
                <label>Lama pengalaman relevan (bulan)<input type="number" name="months" min="0" max="900" value="{{ old('months', $details['months'] ?? '') }}"></label>
                <label class="full">Ringkasan pengalaman relevan<textarea name="experience" maxlength="3000">{{ old('experience', $details['experience'] ?? '') }}</textarea></label>
            </div>
            <p class="hint">Untuk lulusan D-III rumpun teknik, isi minimal 12 bulan pengalaman relevan dan unggah surat keterangan kerja.</p>
        </section>
        <section class="card">
            <h2>Mata kuliah dan evaluasi diri</h2>
            <p>Pilih metode pengajuan untuk setiap mata kuliah yang relevan. OJT memerlukan pemeriksaan khusus. Tugas Akhir tidak dapat diajukan.</p>
            <p class="hint">Untuk perolehan kredit, isi Formulir Evaluasi Diri (FED) dengan SB (Sangat Baik), B (Baik), atau TP (Tidak Pernah). Gunakan kode bukti yang tercantum dalam portofolio, misalnya B01. Indikator FED mengikuti dokumen orientasi TRBU dan perlu dicocokkan asesor dengan RPS resmi.</p>
            @foreach ($courses as $code => $course)
                @continue($code === '6TRBUA849')
                @php
                    $claim = $claims[$code] ?? [];
                    $selected = old('courses.' . $code, $claim['mechanism'] ?? '');
                @endphp
                <details class="course" @if($selected) open @endif>
                    <summary>{{ $code }} · {{ $course['name'] }} <small>{{ $course['credits'] }} SKS</small></summary>
                    <label>Jenis pengajuan
                        <select name="courses[{{ $code }}]" data-mechanism>
                            <option value="">Tidak diajukan</option>
                            <option value="transfer" @if($selected === 'transfer') selected @endif>Transfer kredit</option>
                            <option value="acquisition" @if($selected === 'acquisition') selected @endif>Perolehan kredit</option>
                        </select>
                    </label>
                    <fieldset data-section="transfer">
                        <legend>Mata kuliah asal</legend>
                        <label>Nama, kode, SKS, dan nilai mata kuliah asal
                            <input name="transfer[{{ $code }}]" maxlength="300" value="{{ old('transfer.' . $code, $claim['origin'] ?? '') }}">
                        </label>
                    </fieldset>
                    <fieldset data-section="acquisition">
                        <legend>Evaluasi diri</legend>
                        @foreach ($course['indicators'] as $index => $indicator)
                            <p>{{ $indicator }}</p>
                            <div class="grid fields">
                                <label>Penilaian diri
                                    <select name="fed[{{ $code }}][{{ $index }}][rating]">
                                        <option value="">Pilih</option>
                                        @foreach (['SB', 'B', 'TP'] as $rating)
                                            <option @if(old("fed.$code.$index.rating", $claim['ratings'][$index]['rating'] ?? '') === $rating) selected @endif>{{ $rating }}</option>
                                        @endforeach
                                    </select>
                                </label>
                                <label>Kode bukti
                                    <input name="fed[{{ $code }}][{{ $index }}][evidence]" maxlength="100" value="{{ old("fed.$code.$index.evidence", $claim['ratings'][$index]['evidence'] ?? '') }}">
                                </label>
                            </div>
                        @endforeach
                    </fieldset>
                </details>
            @endforeach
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
            <label class="check"><input type="checkbox" name="declaration" value="1" required> Saya menyatakan bahwa data dan bukti yang saya berikan benar, mengizinkan verifikasi kepada pihak terkait, dan bersedia mengikuti jadwal asesmen.</label>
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
