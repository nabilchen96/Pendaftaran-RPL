<div class="modal fade" id="rpl-verification" tabindex="-1" aria-labelledby="rpl-verification-title" aria-hidden="true">
    <div class="modal-dialog">
        <form id="rpl-verification-form" class="modal-content" action="{{ url('/update-verifikasi-berkas') }}" method="post">
            @csrf
            <input type="hidden" name="id" value="{{ $catar->id }}">
            <div class="modal-header">
                <h2 class="modal-title h5" id="rpl-verification-title">Verifikasi berkas</h2>
                <button class="close" type="button" data-dismiss="modal" aria-label="Tutup">&times;</button>
            </div>
            <div class="modal-body">
                <p class="alert alert-danger" role="alert" hidden></p>
                <div class="form-group">
                    <label for="rpl-review-status">Hasil verifikasi</label>
                    <select id="rpl-review-status" class="form-control" name="status_berkas" required>
                        <option value="">Pilih hasil verifikasi</option>
                        <option>Lolos Berkas</option>
                        <option>Berkas Ditolak</option>
                    </select>
                </div>
                <div class="form-group mb-0">
                    <label for="rpl-review-note">Catatan untuk peserta</label>
                    <textarea id="rpl-review-note" class="form-control" name="alasan_ditolak" rows="3" maxlength="3000"></textarea>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan verifikasi</button>
            </div>
        </form>
    </div>
</div>

@push('script')
<script>
    document.getElementById('rpl-verification-form').addEventListener('submit', async (event) => {
        event.preventDefault();
        const form = event.currentTarget;
        const button = form.querySelector('[type="submit"]');
        const error = form.querySelector('[role="alert"]');
        button.disabled = true;
        error.hidden = true;

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: { Accept: 'application/json' },
            });
            const result = await response.json();
            if (response.ok && result.responCode === 1) {
                window.location.reload();
                return;
            }
            error.textContent = typeof result.respon === 'string'
                ? result.respon : 'Periksa hasil verifikasi dan coba lagi.';
        } catch {
            error.textContent = 'Verifikasi belum tersimpan. Coba lagi.';
        }
        error.hidden = false;
        button.disabled = false;
    });
</script>
@endpush
