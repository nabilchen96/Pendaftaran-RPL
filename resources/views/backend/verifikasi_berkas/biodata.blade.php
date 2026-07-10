<form>
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">NIK <sup class="text-danger">*</sup></label>
                <input name="nik" id="nik" type="number" placeholder="NIK" class="form-control form-control-sm"
                    aria-describedby="emailHelp" value="{{ $data->nik }}" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nama Lengkap <sup class="text-danger">*</sup></label>
                <input name="name" id="name" type="text" placeholder="Nama Lengkap"
                    class="form-control form-control-sm" value="{{ $data->name }}" aria-describedby="emailHelp"
                    required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>Tanggal Lahir <sup class="text-danger">*</sup></label>
                <input name="tanggal_lahir" id="tanggal_lahir" type="date" placeholder="Tanggal Lahir"
                    class="form-control form-control-sm" value="{{ $data->tanggal_lahir }}" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Tempat Lahir <sup class="text-danger">*</sup></label>
                <input name="tempat_lahir" id="tempat_lahir" type="text" placeholder="Tempat Lahir"
                    class="form-control form-control-sm" value="{{ $data->tempat_lahir }}" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>Tinggi Badan <sup class="text-danger">*</sup></label>
                <input name="tinggi_badan" id="tinggi_badan"
                    oninput="
                    this.value = this.value
                        .replace(',', '.')
                        .replace(/[^0-9.]/g, '')
                "
                    type="text" placeholder="Tinggi Badan" class="form-control form-control-sm"
                    value="{{ $data->tinggi_badan }}" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Berat Badan <sup class="text-danger">*</sup></label>
                <input name="berat_badan" id="berat_badan"
                    oninput="
                    this.value = this.value
                        .replace(',', '.')
                        .replace(/[^0-9.]/g, '')
                "
                    type="text" placeholder="Berat Badan" class="form-control form-control-sm"
                    value="{{ $data->berat_badan }}" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>Jenis Kelamin <sup class="text-danger">*</sup></label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control">
                    <option value="">--PILIH JENIS KELAMIN--</option>
                    <option {{ $data->jenis_kelamin == 'Laki-laki' ? 'selected' : '' }} name='L'>Laki-laki
                    </option>
                    <option {{ $data->jenis_kelamin == 'Perempuan' ? 'selected' : '' }} name='P'>Perempuan
                    </option>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Agama <sup class="text-danger">*</sup></label>
                <select name="agama" id="agama" class="form-control">
                    <option value="">--PILIH AGAMA--</option>
                    <option {{ $data->agama == 'Islam' ? 'selected' : '' }}>Islam</option>
                    <option {{ $data->agama == 'Kristen' ? 'selected' : '' }}>Kristen</option>
                    <option {{ $data->agama == 'Katolik' ? 'selected' : '' }}>Katolik</option>
                    <option {{ $data->agama == 'Hindu' ? 'selected' : '' }}>Hindu</option>
                    <option {{ $data->agama == 'Budha' ? 'selected' : '' }}>Budha</option>
                    <option {{ $data->agama == 'Konghucu' ? 'selected' : '' }}>Konghucu</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Email address <sup class="text-danger">*</sup></label>
                <input readonly name="email" id="email" type="email" placeholder="email"
                    class="form-control form-control-sm" value="{{ $data->email }}" aria-describedby="emailHelp"
                    required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>No Telpon/HP <sup class="text-danger">*</sup></label>
                <input name="no_hp" id="no_hp" type="number" placeholder="Nomor HP"
                    class="form-control form-control-sm" value="{{ $data->no_hp }}" required>
            </div>
        </div>
    </div>
    {{-- alamat rumah  --}}

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Provinsi <sup class="text-danger">*</sup></label>
                <input name="provinsi" id="provinsi" value="{{ $data->provinsi }}" type="text"
                    placeholder="Provinsi" class="form-control form-control-sm">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Kota/Kabupaten <sup class="text-danger">*</sup></label>
                <input name="kota" id="kota" value="{{ $data->kota }}" type="text"
                    placeholder="Kota/Kabupaten" class="form-control">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Kelurahan <sup class="text-danger">*</sup></label>
                <input name="kelurahan" id="kelurahan" value="{{ $data->kelurahan }}" type="text"
                    placeholder="Kelurahan" class="form-control form-control-sm">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>RT <sup class="text-danger">*</sup></label>
                <input name="RT" id="RT" type="number" placeholder="RT" class="form-control"
                    value="{{ $data->RT }}">
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">RW <sup class="text-danger">*</sup></label>
                <input name="RW" id="RW" type="number" placeholder="RW"
                    class="form-control form-control-sm" value="{{ $data->RW }}">
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Nama Jalan <sup class="text-danger">*</sup></label>
                <input name="jalan" id="jalan" type="text" value="{{ $data->jalan }}"
                    placeholder="Nama Jalan" class="form-control">
            </div>
        </div>
    </div>

</form>

@push('script')
    <script>
        form.onsubmit = (e) => {

            let formData = new FormData(form);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                    method: 'post',
                    url: '/store-biodata-catar',
                    data: formData,
                })
                .then(function(res) {
                    //handle success         
                    if (res.data.responCode == 1) {

                        Swal.fire({
                            icon: 'success',
                            title: 'Sukses',
                            text: res.data.respon,
                            timer: 3000,
                            showConfirmButton: false
                        })

                    } else {

                    }

                    document.getElementById("tombol_kirim").disabled = false;
                })
                .catch(function(res) {
                    document.getElementById("tombol_kirim").disabled = false;
                    //handle error
                    console.log(res);
                });
        }
    </script>
@endpush
