<p>Biaya pendaftaran: <strong>Rp{{ number_format(\App\Models\RplApplication::REGISTRATION_FEE, 0, ',', '.') }}</strong></p>
<p>Status: <strong>{{ $application->paymentStatus() }}</strong></p>
@if ($application->virtual_account)
    <dl>
        <dt>Nomor virtual account</dt><dd>{{ $application->virtual_account }}</dd>
        <dt>Bank</dt><dd>{{ $application->payment_bank }}</dd>
        <dt>Batas pembayaran</dt><dd>{{ $application->payment_due_on }} WIB</dd>
    </dl>
@elseif (config('rpl.require_va') && !$application->submitted_at)
    <p>Keuangan akan mencatat nomor VA di halaman ini setelah bank menerbitkannya.</p>
@endif
@if ($application->payment_note)
    <p>{{ $application->payment_note }}</p>
@endif
