@extends('rpl.layout')
@section('title', 'Rincian pembayaran pendaftaran')

@section('content')
<div class="shell page">
    <a href="{{ route('rpl.payments') }}">← Daftar pembayaran</a>
    <h1>{{ $application->number() }} · {{ $application->user->name }}</h1>
    <section class="card">
        <h2>Tagihan pendaftaran</h2>
        @include('rpl.payment-summary')
        @if (isset($application->documents['payment']))
            <p><a href="{{ route('rpl.download', [$application, 'payment']) }}">Unduh bukti pembayaran</a></p>
        @endif
    </section>
    @if (!$application->payment_verified_at && in_array($application->status, ['draft', 'revision'], true) && !isset($application->documents['payment']))
        <section class="card">
            <h2>Catat VA</h2>
            <p>Gunakan nomor VA aktif yang telah diterbitkan bank untuk pemohon ini.</p>
            <form class="stack" method="post" action="{{ route('rpl.payment.update', $application) }}">
                @csrf
                <div class="grid fields">
                    <label>Nomor VA<input name="virtual_account" inputmode="numeric" pattern="[0-9]{6,24}" value="{{ old('virtual_account', $application->virtual_account) }}" required></label>
                    <label>Bank<input name="payment_bank" maxlength="80" value="{{ old('payment_bank', $application->payment_bank) }}" required></label>
                    <label>Batas bayar<input name="payment_due_on" type="date" value="{{ old('payment_due_on', $application->payment_due_on) }}" required></label>
                </div>
                <button name="action" value="assign">Simpan VA</button>
            </form>
        </section>
    @endif
    @if (!$application->payment_verified_at && isset($application->documents['payment']) && in_array($application->status, ['submitted', 'revision'], true))
        <section class="card">
            <h2>Periksa pembayaran</h2>
            <p>Cocokkan bukti dengan mutasi bank sebelum mengonfirmasi. Catatan ditampilkan kepada pemohon.</p>
            <form class="stack" method="post" action="{{ route('rpl.payment.update', $application) }}">
                @csrf
                <label>Catatan pemeriksaan<textarea name="payment_note" maxlength="1000" required>{{ old('payment_note') }}</textarea></label>
                <div class="actions">
                    <button name="action" value="confirm">Konfirmasi pembayaran</button>
                    <button name="action" value="reject" class="secondary">Minta bukti pengganti</button>
                </div>
            </form>
        </section>
    @endif
</div>
@endsection
