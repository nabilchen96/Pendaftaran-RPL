<form id="formPendidikan">
    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Asal Sekolah <sup class="text-danger">*</sup></label>
                <input name="asal_sekolah" id="asal_sekolah" type="text" placeholder="Asal Sekolah"
                    class="form-control form-control-sm" value="{{ $data->asal_sekolah }}" required>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Kota Sekolah <sup class="text-danger">*</sup></label>
                <input name="kota_sekolah" id="kota_sekolah" type="text" placeholder="Kota Sekolah"
                    class="form-control form-control-sm" value="{{ $data->kota_sekolah }}" required>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Jurusan<sup class="text-danger">*</sup></label>
                <input name="asal_jurusan" id="asal_jurusan" type="text" placeholder="Jurusan"
                    class="form-control form-control-sm" value="{{ $data->asal_jurusan }}" required>
            </div>
        </div>
        <div class="col-lg-6">
            {{-- <div class="form-group">
                <label for="exampleInputEmail1">Nomor Ijazah <sup
                        class="text-danger">*</sup></label>
                <input name="nomor_ijazah" id="nomor_ijazah" type="text"
                    placeholder="Nomor Ijazah" class="form-control form-control-sm"
                    value="{{ $data->nomor_ijazah }}" required>
            </div> --}}
            <div class="form-group">
                <label for="exampleInputEmail1">Tahun Lulus <sup class="text-danger">*</sup></label>
                <input name="tahun_lulus" id="tahun_lulus" type="number" placeholder="tahun lulus"
                    class="form-control form-control-sm" value="{{ $data->tahun_lulus }}" required>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Nilai Rata-rata Ijazah / Rapor<sup class="text-danger">*</sup></label>
                <input name="nilai_ijazah_rapot" id="nilai_ijazah_rapot"  step="0.01" type="number" placeholder="Nilai Rata Rata Ijazah Atau Rapot"
                    class="form-control form-control-sm" value="{{ @$data->nilai_ijazah_rapot }}" required>

                <ul class="text-info mt-2" style="font-size: 11px;">
                    <li>
                        Gunakan titik jika nilai memiliki koma
                    </li>
                    <li>
                        Jika tahun lulus di bawah {{ date('Y') }} gunakan nilai rata-rata ijazah
                    </li>
                    <li>
                        Jika tahun lulus {{ date('Y') }} gunakan nilai rata-rata kelas 11 semester  2/genap dan kelas 12 semester 1/gasal. Dan rata-ratakan kedua nilai tersebut.
                    </li>
                </ul>

            </div>
            {{-- <div class="form-group">
                <label for="exampleInputEmail1">Tahun Lulus <sup
                        class="text-danger">*</sup></label>
                <input name="tahun_lulus" id="tahun_lulus" type="number"
                    placeholder="tahun lulus" class="form-control form-control-sm"
                    value="{{ $data->tahun_lulus }}" required>
            </div> --}}
            {{-- <div class="form-group">
                <label for="exampleInputEmail1">Nilai Bahasa Inggris <sup class="text-danger">*</sup></label>
                <input name="nilai_bhs_inggris" id="nilai_bhs_inggris" type="number" placeholder="Nilai Bahasa Inggris"
                    class="form-control" value="{{ $data->nilai_bhs_inggris }}" required>

                <ul class="text-info mt-2" style="font-size: 11px;">
                    <li>
                        Jika tahun lulus di bawah {{ date('Y') }} gunakan nilai rata-rata ijazah B. Inggris
                    </li>
                    <li>
                        Jika tahun lulus {{ date('Y') }} gunakan nilai rata-rata rapot B. Inggris semester 4(kelas 11 semester genap) dan
                        semester 5(kelas 12 semester ganjil) Dan rata-ratakan kedua nilai B. Inggris.
                    </li>
                </ul>
            </div> --}}
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Prodi Pilihan <sup class="text-danger">*</sup></label>
                <select name="prodi_id" id="prodi_id" class="form-control" required>

                    <?php $prodi = DB::table('prodis')
                        ->where('status', 'Aktif')
                        ->get(); ?>

                    @foreach ($prodi as $item)
                        <option {{ $data->prodi_id == $item->id ? 'selected' : '' }} value="{{ $item->id }}">
                            {{ $item->nama_prodi }}</option>
                    @endforeach

                </select>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-6">
            {{-- <div class="form-group">
                <label for="exampleInputEmail1">Nilai Bahasa Inggris <sup
                        class="text-danger">*</sup></label>
                <input name="nilai_bhs_inggris" id="nilai_bhs_inggris" type="number"
                    placeholder="Nilai Bahasa Inggris" class="form-control"
                    value="{{ $data->nilai_bhs_inggris }}" required>
            </div> --}}
            <div class="form-group">
                <label for="exampleInputEmail1">Alasan Memilih Prodi <sup class="text-danger">*</sup></label>
                <textarea name="alasan_memilih_prodi" placeholder="Alasan Memilih Prodi" id="alasan_memilih_prodi" cols="30"
                    rows="5" class="form-control">{{ $data->alasan_memilih_prodi }}</textarea>
            </div>
        </div>
        <div class="col-lg-6">
            {{-- <div class="form-group">
                <label for="exampleInputEmail1">Nilai Rata-rata Ijazah<sup
                        class="text-danger">*</sup></label>
                <input name="nilai_mtk" id="nilai_mtk" type="number"
                    placeholder="Nilai Rata Rata Ijazah" class="form-control form-control-sm"
                    value="{{ $data->nilai_mtk }}" required>
            </div> --}}
            
        </div>
    </div>

    <button id="tombol_kirim" class="btn btn-primary">Submit</button>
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
