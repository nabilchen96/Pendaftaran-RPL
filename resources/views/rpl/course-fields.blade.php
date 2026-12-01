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
                <label class="full">Catatan pemohon (opsional)
                    <textarea name="fed[{{ $code }}][{{ $index }}][note]" maxlength="1000">{{ old("fed.$code.$index.note", $claim['ratings'][$index]['note'] ?? '') }}</textarea>
                </label>
            </div>
        @endforeach
    </fieldset>
</details>
