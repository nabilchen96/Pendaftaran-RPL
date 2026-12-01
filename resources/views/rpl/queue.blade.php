@extends('rpl.layout')
@section('title', 'Pengelolaan RPL')

@section('content')
<div class="shell page">
    <p class="eyebrow">{{ auth()->user()->role }}</p>
    <h1>Pengelolaan permohonan</h1>
    @if (in_array(auth()->user()->role, ['Admin', 'Panitia'], true))
        <div class="actions">
            <a href="{{ route('rpl.schedule') }}">Kelola jadwal</a>
            @if (auth()->user()->role === 'Admin')
                <a href="{{ route('rpl.payments') }}">Pembayaran</a>
            @endif
        </div>
    @endif
    <div class="metric-grid">
        <div class="card"><strong>{{ $counts->sum() }}</strong><p><a href="{{ route('rpl.dashboard') }}">Semua tahap</a></p></div>
        @foreach ($counts as $stage => $total)
            <div class="card">
                <strong>{{ $total }}</strong>
                <p><a href="{{ route('rpl.dashboard', ['status' => $stage]) }}" @if($status === $stage) aria-current="true" @endif>{{ \App\Models\RplApplication::LABELS[$stage] }}</a></p>
            </div>
        @endforeach
    </div>
    <div class="card table-wrap">
        <table>
            <thead><tr><th scope="col">Nomor</th><th scope="col">Pemohon</th><th scope="col">Tahapan</th></tr></thead>
            <tbody>
                @forelse ($applications as $application)
                    <tr>
                        <th scope="row"><a href="{{ route('rpl.review', $application) }}">{{ $application->number() }}</a></th>
                        <td>{{ $application->user->name }}</td>
                        <td>{{ \App\Models\RplApplication::LABELS[$application->status] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="3">Belum ada permohonan untuk peran Anda.</td></tr>
                @endforelse
            </tbody>
        </table>
        @include('rpl.pagination')
    </div>
</div>
@endsection
