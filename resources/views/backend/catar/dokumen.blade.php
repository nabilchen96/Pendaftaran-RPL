<h4>Dokumen pendukung RPL</h4>
<p>Unggah PDF, JPG, atau PNG hingga 10 MB per berkas. Bukti pembayaran pendaftaran tetap dikelola melalui menu pembayaran.</p>
<ul class="rpl-documents">
    @foreach (\App\Models\RplKelengkapan::DOCUMENTS as $key => $label)
        @php($hasDocument = isset($documents[$key]))
        <li class="rpl-document">
            <div class="rpl-document-heading">
                @if ($editable)
                    <label for="dokumen-{{ $key }}">{{ $label }}</label>
                @else
                    <strong>{{ $label }}</strong>
                @endif
                @if ($hasDocument)
                    <span class="rpl-document-status rpl-document-ready">Terunggah</span>
                @elseif (in_array($key, $required, true))
                    <span class="rpl-document-status">Wajib · Belum diunggah</span>
                @endif
            </div>
            @if ($hasDocument)
                <a class="rpl-download" href="{{ route('rpl.kelengkapan.download', [$catar, $key]) }}">Unduh berkas<span class="sr-only"> {{ $label }}</span></a>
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
