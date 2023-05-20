<form>
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">NIK <sup class="text-danger">*</sup></label>
                <input name="nik" id="nik" type="number" placeholder="NIK" class="form-control form-control-sm"
                    aria-describedby="emailHelp" value="{{ $data->nik }}" required readonly>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nama Lengkap <sup class="text-danger">*</sup></label>
                <input name="name" id="name" type="text" placeholder="Nama Lengkap"
                    class="form-control form-control-sm" value="{{ $data->name }}" readonly aria-describedby="emailHelp"
                    required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>Tanggal Lahir <sup class="text-danger">*</sup></label>
                <input name="tanggal_lahir" id="tanggal_lahir" type="date" placeholder="Tanggal Lahir"
                    class="form-control form-control-sm" value="{{ $data->tanggal_lahir }}" readonly required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Tempat Lahir <sup class="text-danger">*</sup></label>
                <input name="tempat_lahir" id="tempat_lahir" type="text" placeholder="Tempat Lahir"
                    class="form-control form-control-sm" value="{{ $data->tempat_lahir }}" readonly required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label>Jenis Kelamin <sup class="text-danger">*</sup></label>
                <select name="jenis_kelamin" id="jenis_kelamin" class="form-control" readonly >
                    <option {{ $data->jenis_kelamin ? 'Laki-laki' : '' }}>Laki-laki</option>
                    <option {{ $data->jenis_kelamin ? 'Perempuan' : '' }}>Perempuan</option>
                </select>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Agama <sup class="text-danger">*</sup></label>
                <select name="agama" id="agama" class="form-control" readonly >
                    <option {{ $data->jenis_kelamin ? 'Islam' : '' }}>Islam</option>
                    <option {{ $data->jenis_kelamin ? 'Kristen' : '' }}>Kristen</option>
                    <option {{ $data->jenis_kelamin ? 'Katolik' : '' }}>Katolik</option>
                    <option {{ $data->jenis_kelamin ? 'Hindu' : '' }}>Hindu</option>
                    <option {{ $data->jenis_kelamin ? 'Budha' : '' }}>Budha</option>
                    <option {{ $data->jenis_kelamin ? 'Konghucu' : '' }}>Konghucu</option>
                </select>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Email address <sup class="text-danger">*</sup></label>
                <input name="email" id="email" type="email" placeholder="email"
                    class="form-control form-control-sm" value="{{ $data->email }}" readonly aria-describedby="emailHelp"
                    required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>No Telpon/HP <sup class="text-danger">*</sup></label>
                <input name="no_hp" id="no_hp" type="text" placeholder="Nomor HP"
                    class="form-control form-control-sm" value="{{ $data->no_hp }}" readonly required>
            </div>
        </div>
    </div>
    {{-- alamat rumah  --}}

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Provinsi <sup class="text-danger">*</sup></label>
                <input name="provinsi" id="provinsi" value="{{ $data->provinsi }}" type="text" placeholder="Provinsi"
                    class="form-control form-control-sm" readonly>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Kota/Kabupaten <sup class="text-danger">*</sup></label>
                <input name="kota" id="kota" value="{{ $data->kota }}" type="text" placeholder="Kota/Kabupaten" class="form-control" readonly>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Kelurahan <sup class="text-danger">*</sup></label>
                <input name="kelurahan" id="kelurahan" value="{{ $data->kelurahan }}" type="text" placeholder="Kelurahan"
                    class="form-control form-control-sm" readonly>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>RT <sup class="text-danger">*</sup></label>
                <input name="RT" id="RT" type="text" placeholder="RT" class="form-control"
                    value="{{ $data->RT }}" readonly>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">RW <sup class="text-danger">*</sup></label>
                <input name="RW" id="RW" type="text" placeholder="RW"
                    class="form-control form-control-sm" value="{{ $data->RW }}" readonly>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label>Nama Jalan <sup class="text-danger">*</sup></label>
                <input name="jalan" id="jalan" type="text" value="{{ $data->jalan }}"
                    placeholder="Nama Jalan" class="form-control" readonly>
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
