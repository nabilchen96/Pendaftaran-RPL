<h4>Pendidikan dan pekerjaan (F02)</h4>
@php
    $education = $kelengkapan->pendidikan ?? [];
    $claims = (array) old('mata_kuliah', $education['mata_kuliah'] ?? []);
    $fields = [
        'asal_sekolah' => ['Perguruan tinggi asal', $catar->asal_sekolah, true],
        'asal_jurusan' => ['Program studi asal', $catar->asal_jurusan, true],
        'kota_sekolah' => ['Kota perguruan tinggi asal', $catar->kota_sekolah, false],
        'tahun_lulus' => ['Tahun lulus', $catar->tahun_lulus, true],
        'nomor_ijazah' => ['Nomor ijazah', $catar->nomor_ijazah, false],
        'nim' => ['NIM asal', $education['nim'] ?? '', false],
        'ipk' => ['IPK terakhir', $education['ipk'] ?? '', false],
        'instansi' => ['Instansi kerja', $education['instansi'] ?? '', false],
        'jabatan' => ['Jabatan', $education['jabatan'] ?? '', false],
        'lama_kerja' => ['Lama pengalaman relevan (bulan)', $education['lama_kerja'] ?? '', false],
    ];
@endphp
<div class="row">
    <div class="col-md-6 form-group">
        <label for="program">Program studi tujuan saat mendaftar</label>
        <input id="program" class="form-control" value="{{ $program ?? '–' }}" readonly>
    </div>
    <div class="col-md-6 form-group">
        <label for="kelompok_asal">Kelompok pendidikan asal</label>
        <select id="kelompok_asal" name="kelompok_asal" class="form-control" required>
            <option value="">Pilih</option>
            @foreach (\App\Models\RplKelengkapan::PROGRAMS as $key => $label)
                <option value="{{ $key }}" @if(old('kelompok_asal', $education['kelompok_asal'] ?? '') === $key) selected @endif>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    @foreach ($fields as $key => [$label, $value, $required])
        <div class="col-md-6 form-group">
            <label for="{{ $key }}">{{ $label }}{{ $required ? '' : ' (jika ada)' }}</label>
            <input id="{{ $key }}" name="{{ $key }}" class="form-control" value="{{ old($key, $value) }}"
                @if ($key === 'ipk') type="number" min="0" max="4" step="0.01"
                @elseif ($key === 'lama_kerja') type="number" min="0" max="900"
                @elseif ($key === 'tahun_lulus') type="number" min="1950" max="{{ now()->year }}"
                @else type="text" @endif
                @if($required) required @endif>
        </div>
    @endforeach
    <div class="col-12 form-group">
        <label for="pengalaman">Ringkasan pengalaman yang relevan</label>
        <textarea id="pengalaman" name="pengalaman" class="form-control" rows="3" maxlength="3000">{{ old('pengalaman', $education['pengalaman'] ?? '') }}</textarea>
        <small>Lulusan D-III rumpun teknik harus mencantumkan pengalaman relevan minimal 12 bulan dan mengunggah surat keterangan kerja.</small>
    </div>
</div>

<h4>Mata kuliah yang diajukan</h4>
<p>Pilih transfer kredit untuk pendidikan formal asal, atau perolehan kredit untuk pengalaman kerja dan pembelajaran nonformal atau informal. Tugas Akhir tidak dapat diajukan.</p>
@foreach ($courses as $semester => $items)
    <details @if($loop->first || array_intersect_key(array_filter($claims), $items->all())) open @endif>
        <summary>Semester {{ $semester }}</summary>
        <div class="row mt-3">
            @foreach ($items as $code => $course)
                <div class="col-md-6 form-group">
                    <label for="{{ $code }}">{{ $course['name'] }} <small>{{ $code }} · {{ $course['credits'] }} SKS</small></label>
                    <select id="{{ $code }}" name="mata_kuliah[{{ $code }}]" class="form-control">
                        <option value="">Tidak diajukan</option>
                        <option value="transfer" @if(($claims[$code] ?? null) === 'transfer') selected @endif>Transfer kredit</option>
                        <option value="perolehan" @if(($claims[$code] ?? null) === 'perolehan') selected @endif>Perolehan kredit</option>
                    </select>
                </div>
            @endforeach
        </div>
    </details>
@endforeach
<div class="form-check mt-3">
    <input type="checkbox" class="form-check-input" id="pernyataan" name="pernyataan" value="1" @if(old('pernyataan', $education['pernyataan'] ?? false)) checked @endif required>
    <label class="form-check-label" for="pernyataan">Saya bertanggung jawab atas kebenaran isian, mengizinkan verifikasi kepada pihak terkait, dan bersedia mengikuti asesmen sesuai jadwal.</label>
</div>
