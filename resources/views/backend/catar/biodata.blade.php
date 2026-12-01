<h4>Identitas pemohon (F02)</h4>
@php
    $biodata = $kelengkapan->biodata ?? [];
    $fields = [
        'name' => ['Nama lengkap', $participant->name, true],
        'nik' => ['NIK', $catar->nik, true, 'text', '[0-9]{16}'],
        'tempat_lahir' => ['Tempat lahir', $catar->tempat_lahir, true],
        'tanggal_lahir' => ['Tanggal lahir', $catar->tanggal_lahir, true, 'date'],
        'kebangsaan' => ['Kebangsaan', $biodata['kebangsaan'] ?? '', true],
        'no_hp' => ['Nomor ponsel/WhatsApp', $catar->no_hp, true, 'tel', '[0-9]{8,13}'],
        'telepon_rumah' => ['Telepon rumah', $biodata['telepon_rumah'] ?? '', false, 'tel'],
        'telepon_kantor' => ['Telepon kantor', $biodata['telepon_kantor'] ?? '', false, 'tel'],
        'provinsi' => ['Provinsi', $catar->provinsi, true],
        'kota' => ['Kabupaten/kota', $catar->kota, true],
        'kode_pos' => ['Kode pos', $biodata['kode_pos'] ?? $catar->kodepos, false, 'text', '[0-9]{5}'],
    ];
@endphp
<div class="row">
    @foreach ($fields as $key => [$label, $value, $required])
        <div class="col-md-6 form-group">
            <label for="{{ $key }}">{{ $label }}{{ $required ? '' : ' (opsional)' }}</label>
            <input id="{{ $key }}" name="{{ $key }}" class="form-control" type="{{ $fields[$key][3] ?? 'text' }}"
                value="{{ old($key, $value) }}"
                @isset($fields[$key][4]) pattern="{{ $fields[$key][4] }}" inputmode="numeric" @endisset
                @if($required) required @endif>
        </div>
    @endforeach
    @foreach (['jenis_kelamin' => ['Jenis kelamin', $catar->jenis_kelamin, ['Laki-laki', 'Perempuan']], 'status_perkawinan' => ['Status perkawinan', $biodata['status_perkawinan'] ?? '', ['Lajang', 'Menikah', 'Pernah menikah']]] as $key => [$label, $value, $options])
        <div class="col-md-6 form-group">
            <label for="{{ $key }}">{{ $label }}</label>
            <select id="{{ $key }}" name="{{ $key }}" class="form-control" required>
                <option value="">Pilih</option>
                @foreach ($options as $option)
                    <option value="{{ $option }}" @if(old($key, $value) === $option) selected @endif>{{ $option }}</option>
                @endforeach
            </select>
        </div>
    @endforeach
    <div class="col-md-6 form-group">
        <label for="email">Email akun</label>
        <input id="email" class="form-control" type="email" value="{{ $participant->email }}" readonly>
    </div>
    <div class="col-12 form-group">
        <label for="jalan">Alamat domisili</label>
        <textarea id="jalan" name="jalan" class="form-control" rows="2" maxlength="255" required>{{ old('jalan', $catar->jalan) }}</textarea>
    </div>
</div>
