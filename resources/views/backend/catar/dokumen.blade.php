<h4>Dokumen pendukung RPL</h4>
<p>Unggah PDF, JPG, atau PNG hingga 10 MB per berkas. Pilih jenis pengajuan pada tab Pendidikan untuk melihat lampiran yang diwajibkan.</p>
<p>Bukti pembayaran pendaftaran tetap dikelola melalui menu pembayaran.</p>
@php($required = $kelengkapan->requiredDocuments())
<ul class="document-list list-unstyled">
    @foreach (\App\Models\RplKelengkapan::DOCUMENTS as $key => $label)
        <li class="border rounded p-3">
            <label class="font-weight-bold" for="dokumen-{{ $key }}">{{ $label }}</label>
            @if (isset($documents[$key]))
                <a class="ml-2" href="{{ route('rpl.kelengkapan.download', [$catar, $key]) }}">Unduh {{ $label }}</a>
            @elseif (in_array($key, $required, true))
                <span class="badge badge-warning ml-2">Belum diunggah · Wajib</span>
            @endif
            @if ($editable)
                <input id="dokumen-{{ $key }}" name="dokumen[{{ $key }}]" type="file" class="form-control"
                    accept=".pdf,.jpg,.jpeg,.png">
            @endif
            @if ($key === 'fed')
                <small>Isi penilaian diri per indikator untuk mata kuliah perolehan kredit. Gunakan kode bukti B01, B02, dan seterusnya yang sesuai dengan daftar portofolio.</small>
            @endif
        </li>
    @endforeach
</ul>
