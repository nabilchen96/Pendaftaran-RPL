@extends('rpl.layout')
@section('title', 'Jadwal RPL')

@section('content')
<div class="shell page">
    <section class="section">
        <h1>Jadwal RPL</h1>
        @if ($calendar->isEmpty())
            <p>Jadwal resmi akan ditampilkan setelah ditetapkan oleh panitia.</p>
        @else
            <div class="card table-wrap">
                <table>
                    <thead><tr><th scope="col">Tahap</th><th scope="col">Periode (WIB)</th><th scope="col">Catatan</th></tr></thead>
                    <tbody>
                        @foreach (\App\Models\RplSchedule::STAGES as $key => $label)
                            @if ($entry = $calendar->get($key))
                                <tr><th scope="row">{{ $label }}</th><td>{{ $entry->opens_on }} – {{ $entry->closes_on }}</td><td>{{ $entry->note ?? '—' }}</td></tr>
                            @endif
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
</div>
@endsection
