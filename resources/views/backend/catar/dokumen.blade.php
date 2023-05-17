<form id="formDokumen">
    
    <div class="row mt-4">
        <div class="col-lg-12">
            <div class="alert alert-info alert-has-icon">
                Upload berkas dengan format jpg, jpeg, png atau pdf. Ukuran dokumen tidak lebih dari 1024kb. Download template Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR
                <a class="text-danger" href="{{ asset('SURAT_PERNYATAAN_MUTLAK.pdf') }}">link</a>, 
                SP taruna <a class="text-danger" href="{{ asset('FORMULIR_PERNYATAAN_CALON_TARUNA_TARUNI.pdf') }}">Link</a> 
                dan Surat Pernyataan Tanggung Jawab Mutlak (SPTJM) Tidak Buta Warna 
                <a class="text-danger" href="{{ asset('SURAT_PERNYATAAN_TANGGUNG_JAWAB_MUTLAK(SPTJM).pdf') }}">Link</a>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Ijazah <sup class="text-danger">*</sup></label>
                <input type="file" id="ijazah" style="padding: 9px;" class="form-control" name="ijazah">
                @if ($dokumen->ijazah)
                    <a href="{{ asset('ijazah') }}/{{ $dokumen->ijazah }}">Lihat Ijazah</a>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Akte Kelahiran <sup class="text-danger">*</sup></label>
                <input type="file" id="akte_kelahiran" style="padding: 9px;" class="form-control" name="akte_kelahiran" >
                @if ($dokumen->akte_kelahiran)
                    <a href="{{ asset('akte_kelahiran') }}/{{ $dokumen->akte_kelahiran }}">Lihat Akte Kelahiran</a>
                @endif
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">KTP <sup class="text-danger">*</sup></label>
                <input type="file" id="ktp" style="padding: 9px;" class="form-control" name="ktp" >
                @if ($dokumen->ktp)
                    <a href="{{ asset('ktp') }}/{{ $dokumen->ktp }}">Lihat KTP</a>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Kartu Keluarga <sup class="text-danger">*</sup></label>
                <input type="file" id="kartu_keluarga" style="padding: 9px;" class="form-control" name="kartu_keluarga" >
                @if ($dokumen->kartu_keluarga)
                    <a href="{{ asset('kartu_keluarga') }}/{{ $dokumen->kartu_keluarga }}">Lihat Kartu Keluarga</a>
                @endif
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Transkrip Nilai <sup class="text-danger">*</sup></label>
                <input type="file" id="transkrip_nilai" style="padding: 9px;" class="form-control" name="transkrip_nilai" >
                @if ($dokumen->transkrip_nilai)
                    <a href="{{ asset('transkrip_nilai') }}/{{ $dokumen->transkrip_nilai }}">Lihat Transkrip Nilai</a>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR<sup class="text-danger">*</sup></label>
                <input type="file" id="sp_menyetujui_hasil_sipencatar" style="padding: 9px;" class="form-control" name="sp_menyetujui_hasil_sipencatar" >
                @if ($dokumen->sp_menyetujui_hasil_sipencatar)
                    <a href="{{ asset('sp_menyetujui_hasil_sipencatar') }}/{{ $dokumen->sp_menyetujui_hasil_sipencatar }}">Lihat Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR</a>
                @endif
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">SP Taruna <sup class="text-danger">*</sup></label>
                <input type="file" id="sp_taruna" style="padding: 9px;" class="form-control" name="sp_taruna" >
                @if ($dokumen->sp_taruna)
                    <a href="{{ asset('sp_taruna') }}/{{ $dokumen->sp_taruna }}">Lihat SP Taruna</a>
                @endif
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Foto<sup class="text-danger">*</sup></label>
                <input type="file" id="foto" style="padding: 9px;" class="form-control" name="foto" >
                @if ($dokumen->foto)
                    <a href="{{ asset('foto') }}/{{ $dokumen->foto }}">Lihat Foto</a>
                @endif
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR <sup class="text-danger">*</sup></label>
                <input type="file" id="sptjm_tidak_buta_warna" style="padding: 9px;" class="form-control" name="sptjm_tidak_buta_warna" >
                @if ($dokumen->sptjm_tidak_buta_warna)
                    <a href="{{ asset('sp_taruna') }}/{{ $dokumen->sptjm_tidak_buta_warna }}">Lihat Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR</a>
                @endif
            </div>
        </div>
    </div>

    <button id="tombol_kirim" class="btn btn-primary">Submit</button>
</form>

@push('script')
    <script>
        formDokumen.onsubmit = (e) => {

            let formData = new FormData(formDokumen);

            e.preventDefault();

            document.getElementById("tombol_kirim").disabled = true;

            axios({
                    method: 'post',
                    url: '/store-dokumen-catar',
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

                        location.reload()

                    } else {

                        Swal.fire({
                            icon: 'warning',
                            title: 'Ada kesalahan',
                            text: `Pastikan file yang diupload adalah pdf, jpg, jpeg, atau png. Dan ukuran file tidak lebih besar dari 1024kb`,
                        })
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
