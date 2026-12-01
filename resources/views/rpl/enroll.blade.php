@extends('rpl.layout')
@section('title', 'Mulai permohonan RPL')

@section('content')
<div class="shell page">
    <section class="card">
        <h1>Mulai permohonan RPL</h1>
        <p>Gunakan akun Anda untuk mengajukan RPL Tipe A pada Program Sarjana Terapan Teknologi Rekayasa Bandar Udara.</p>
        @if ($registrationOpen)
            <form method="post" action="{{ route('rpl.enroll') }}">
                @csrf
                <button>Mulai permohonan</button>
            </form>
        @else
            <p>Pendaftaran RPL sedang ditutup.</p>
        @endif
    </section>
</div>
@endsection
