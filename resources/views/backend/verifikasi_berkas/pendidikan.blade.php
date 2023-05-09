<form>
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Asal Sekolah <sup
                        class="text-danger">*</sup></label>
                <input name="asal_sekolah" id="asal_sekolah" type="text"
                    placeholder="Asal Sekolah" class="form-control form-control-sm"
                    value="{{ $data->asal_sekolah }}" readonly required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Kota Sekolah <sup
                        class="text-danger">*</sup></label>
                <input name="kota_sekolah" id="kota_sekolah" type="text"
                    placeholder="Kota Sekolah" class="form-control form-control-sm"
                    value="{{ $data->kota_sekolah }}" readonly required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Jurusan <sup
                        class="text-danger">*</sup></label>
                <input name="asal_jurusan" id="asal_jurusan" type="text" placeholder="Jurusan"
                    class="form-control form-control-sm" readonly value="{{ $data->asal_jurusan }}"
                    required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nomor Ijazah <sup
                        class="text-danger">*</sup></label>
                <input name="nomor_ijazah" id="nomor_ijazah" type="text"
                    placeholder="Nomor Ijazah" class="form-control form-control-sm"
                    value="{{ $data->nomor_ijazah }}" readonly required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Tahun Lulus <sup
                        class="text-danger">*</sup></label>
                <input name="tahun_lulus" id="tahun_lulus" type="number"
                    placeholder="tahun lulus" class="form-control form-control-sm"
                    value="{{ $data->tahun_lulus }}" readonly required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Prodi Pilihan <sup
                        class="text-danger">*</sup></label>
                <select name="prodi_id" id="prodi_id" readonly class="form-control" required>

                    <?php $prodi = DB::table('prodis')
                        ->where('status', 'Aktif')
                        ->get(); ?>

                    @foreach ($prodi as $item)
                        <option {{ $data->prodi_id == $item->id ? 'selected' : '' }} value="{{ $item->id }}">{{ $item->nama_prodi }}</option>
                    @endforeach

                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nilai Bahasa Inggris <sup
                        class="text-danger">*</sup></label>
                <input name="nilai_bhs_inggris" id="nilai_bhs_inggris" type="number"
                    placeholder="Nilai Bahasa Inggris" class="form-control"
                    value="{{ $data->nilai_bhs_inggris }}" readonly required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nilai Matematika<sup
                        class="text-danger">*</sup></label>
                <input name="nilai_mtk" id="nilai_mtk" type="number"
                    placeholder="Nilai Matematika" class="form-control form-control-sm"
                    value="{{ $data->nilai_mtk }}" readonly required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nilai Fisika <sup
                        class="text-danger">*</sup></label>
                <input name="nilai_fisika" id="nilai_fisika" type="number"
                    placeholder="Nilai Fisika" class="form-control form-control-sm"
                    value="{{ $data->nilai_fisika }}" readonly required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Alasan Memilih Prodi <sup
                        class="text-danger">*</sup></label>
                <textarea name="alasan_memilih_prodi" placeholder="Alasan Memilih Prodi" readonly id="alasan_memilih_prodi" cols="30"
                    rows="5" class="form-control">{{ $data->alasan_memilih_prodi }}</textarea>
            </div>
        </div>
    </div>

    
</form>

@push('script')
    <script>
        formPendidikan.onsubmit = (e) => {

            let formData = new FormData(formPendidikan);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                    method: 'post',
                    url: '/store-pendidikan-catar',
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