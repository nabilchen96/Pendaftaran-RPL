@extends('rpl.layout')
@section('title', 'Pengelolaan RPL')

@section('content')
<div class="shell page">
    <p class="eyebrow">{{ auth()->user()->role }}</p>
    <h1>Pengelolaan permohonan</h1>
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
        @if ($applications->hasPages())
            <nav class="actions" aria-label="Halaman permohonan">
                @if ($applications->previousPageUrl())<a href="{{ $applications->previousPageUrl() }}">Sebelumnya</a>@endif
                <span>Halaman {{ $applications->currentPage() }} dari {{ $applications->lastPage() }}</span>
                @if ($applications->nextPageUrl())<a href="{{ $applications->nextPageUrl() }}">Berikutnya</a>@endif
            </nav>
        @endif
    </div>
</div>
@endsection
