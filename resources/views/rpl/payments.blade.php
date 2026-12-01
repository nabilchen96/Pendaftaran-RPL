@extends('rpl.layout')
@section('title', 'Pembayaran pendaftaran')

@section('content')
<div class="shell page">
    <h1>Pembayaran pendaftaran</h1>
    <div class="metric-grid">
        @foreach (['assigned' => 'VA ditetapkan', 'verified' => 'Pembayaran terverifikasi', 'unverified' => 'Permohonan terkirim belum terverifikasi'] as $key => $label)
            <div class="card"><strong>{{ $summary[$key] }}</strong><p>{{ $label }}</p></div>
        @endforeach
    </div>
    <div class="card table-wrap">
        <table>
            <thead><tr><th scope="col">Nomor</th><th scope="col">Pemohon</th><th scope="col">Status pembayaran</th></tr></thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr>
                        <th scope="row"><a href="{{ route('rpl.payment', $application) }}">{{ $application->number() }}</a></th>
                        <td>{{ $application->user->name }}</td>
                        <td>{{ $application->paymentStatus() }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada permohonan.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('rpl.pagination')
    </div>
</div>
@endsection
