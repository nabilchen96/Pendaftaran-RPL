@extends('rpl.layout')
@section('title', 'Kelola jadwal RPL')

@section('content')
<div class="shell page">
    <a href="{{ route('rpl.dashboard') }}">← Dasbor</a>
    <h1>Kelola jadwal RPL</h1>
    <p>Jadwal tampil di portal setelah pengguna masuk. Tanggal pendaftaran membatasi pembuatan akun dan pengiriman pertama, dalam WIB.</p>
    @foreach (\App\Models\RplSchedule::STAGES as $key => $label)
        @php($entry = $calendar->get($key))
        <section class="card">
            <h2>{{ $label }}</h2>
            <form class="stack" method="post" action="{{ route('rpl.schedule.save', $key) }}">
                @csrf
                <div class="grid fields">
                    <label>Tanggal mulai<input type="date" name="opens_on" value="{{ $entry->opens_on ?? '' }}" required></label>
                    <label>Tanggal selesai<input type="date" name="closes_on" value="{{ $entry->closes_on ?? '' }}" required></label>
                </div>
                <label>Catatan jadwal<textarea name="note" maxlength="1500">{{ $entry->note ?? '' }}</textarea></label>
                <button>Simpan jadwal</button>
            </form>
        </section>
    @endforeach
</div>
@endsection
