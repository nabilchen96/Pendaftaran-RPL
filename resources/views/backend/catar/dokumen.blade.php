<form id="formDokumen">

    <div class="row mt-4">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Ijazah/Rapor <sup class="text-danger">*</sup></label>
                <input type="file" id="ijazah" style="padding: 9px;" class="form-control" name="ijazah">
                @if ($dokumen->ijazah)
                    <a href="{{ asset('ijazah') }}/{{ $dokumen->ijazah }}"><i class="bi bi-file-earmark-text"></i> Lihat
                        Ijazah</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>
                        {{-- Jika tahun lulus di bawah {{ date('Y') }} upload ijazah, 2 lembar (ijazah dan nilai) digabung jadi satu --}}
                        Untuk lulusan di bawah tahun {{ date('Y') }} silakan upload ijazah lembar depan dan lembar
                        belakang dalam satu file PDF
                    </li>
                    <li>
                        {{-- Jika tahun lulus {{ date('Y') }} upload Rapor semester 4(kelas 11 semester genap) dan
                        semester 5(kelas 12 semester ganjil) dan digabung jadi satu file --}}
                        Untuk peserta yang lulus tahun {{ date('Y') }} silakan upload nilai rapor kelas 11 semester
                        2/genap dan kelas 12 semester 1/gasal digabung dalam satu file PDF.
                    </li>
                    <li>
                        format pdf ukuran maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">KTP/KK <sup class="text-danger">*</sup></label>
                <input type="file" id="ktp" style="padding: 9px;" class="form-control" name="ktp">
                @if ($dokumen->ktp)
                    <a href="{{ asset('ktp') }}/{{ $dokumen->ktp }}"><i class="bi bi-file-earmark-text"></i> Lihat
                        KTP</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>Peserta yang sudah berusia 17 tahun dan telah memiliki KTP mengupload foto KTP</li>
                    <li>Peserta yang belum berusia 17 tahun mengupload kartu identitas lain yaitu kartu keluarga (KK)
                        atau kartu identitas anak (KIP)</li>
                    <li>
                        format png, JPG, atau pdf ukuran maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">SP Taruna <sup class="text-danger">*</sup></label>
                <input type="file" id="sp_taruna" style="padding: 9px;" class="form-control" name="sp_taruna">
                @if ($dokumen->sp_taruna)
                    <a href="{{ asset('sp_taruna') }}/{{ $dokumen->sp_taruna }}"><i class="bi bi-file-earmark-text"></i>
                        Lihat SP Taruna</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>Download template SP taruna <a href="{{ asset('sp_taruna/SPT_2026.docx') }}"
                            class="text-danger">Link Download</a></li>
                    <li>
                        format pdf ukuran maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Surat Pernyataan Mutlak menyetujui hasil SIPENCATAR<sup
                        class="text-danger">*</sup></label>
                <input type="file" id="sp_menyetujui_hasil_sipencatar" style="padding: 9px;" class="form-control"
                    name="sp_menyetujui_hasil_sipencatar">
                @if ($dokumen->sp_menyetujui_hasil_sipencatar)
                    <a
                        href="{{ asset('sp_menyetujui_hasil_sipencatar') }}/{{ $dokumen->sp_menyetujui_hasil_sipencatar }}"><i
                            class="bi bi-file-earmark-text"></i> Lihat Surat Pernyataan Mutlak menyetujui hasil
                        SIPENCATAR</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>Download template surat pernyataan mutlak menyetujui hasil SIPENCATAR <a
                            href="{{ asset('sp_menyetujui_hasil_sipencatar/menyetujui_sipencatar_2026.doc') }}"
                            class="text-danger">Link Download</a></li>
                    <li>
                        format pdf ukuran maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Surat Pernyataan SPTJM Tidak Buta Warna<sup
                        class="text-danger">*</sup></label>
                <input type="file" id="sptjm_tidak_buta_warna" style="padding: 9px;" class="form-control"
                    name="sptjm_tidak_buta_warna">
                @if ($dokumen->sptjm_tidak_buta_warna)
                    <a href="{{ asset('sptjm_tidak_buta_warna') }}/{{ $dokumen->sptjm_tidak_buta_warna }}"><i
                            class="bi bi-file-earmark-text"></i> Lihat Surat Pernyataan Mutlak Tidak Buta Warna</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>Download template surat pernyataan SPTJM <a
                            href="{{ asset('sptjm_tidak_buta_warna/SPTJM.docx') }}" class="text-danger">Link
                            Download</a></li>
                    <li>
                        format pdf ukuran maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Foto<sup class="text-danger">*</sup></label>
                <input type="file" id="foto" style="padding: 9px;" class="form-control" name="foto">
                @if ($dokumen->foto)
                    <a href="{{ asset('foto') }}/{{ $dokumen->foto }}"><i class="bi bi-file-earmark-text"></i> Lihat
                        Foto</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>
                        format png, jpg, jpeg maks. 1024kb
                    </li>
                </ul>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-6">
            <div class="form-group">
                <label for="exampleInputEmail1">Surat Pernyataan Kesanggupan Pembayaran Seleksi<sup
                        class="text-danger">*</sup></label>
                <input type="file" id="surat_pernyataan_pembayaran_seleksi" style="padding: 9px;" class="form-control"
                    name="surat_pernyataan_pembayaran_seleksi">
                @if ($dokumen->surat_pernyataan_pembayaran_seleksi)
                    <a href="{{ asset('surat_pernyataan_pembayaran_seleksi') }}/{{ $dokumen->surat_pernyataan_pembayaran_seleksi }}"><i
                            class="bi bi-file-earmark-text"></i> Lihat Surat Pernyataan Kesanggupan Pembayaran Seleksi</a>
                @endif
                <ul class="mt-2 text-info" style="font-size: 11px;">
                    <li>Download template surat pernyataan kesanggupan pembayaran seleksi <a
                            href="{{ asset('SURAT_PERNYATAAN_PEMBAYARAN_SELEKSI.docx') }}" class="text-danger">Link
                            Download</a></li>
                    <li>
                        format pdf ukuran maks. 1024kb
                    </li>
                </ul>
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
                            text: `Pastikan file yang diupload adalah pdf, jpg, atau png. Dan ukuran file tidak lebih besar dari 1024kb`,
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
