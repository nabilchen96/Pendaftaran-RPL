@extends('rpl.layout')
@section('title', 'Pendaftaran RPL Tipe A')

@section('content')
<section class="hero">
    <div class="shell hero-grid">
        <div>
            <p class="eyebrow">Penerimaan Mahasiswa · RPL Tipe A</p>
            <h1>Rekognisi Pembelajaran Lampau</h1>
            <p>Ajukan pengakuan atas pendidikan dan pengalaman Anda untuk melanjutkan studi di Program Sarjana Terapan Teknologi Rekayasa Bandar Udara.</p>
            <div class="actions">
                @auth
                    <a class="button gold" href="{{ route('rpl.dashboard') }}">Buka dasbor</a>
                @elseif (\App\Models\RplApplication::registrationOpen())
                    <a class="button gold" href="{{ route('rpl.register') }}">Mulai pendaftaran</a>
                @endauth
                <a class="hero-link" href="#persyaratan">Lihat persyaratan</a>
            </div>
        </div>
        <aside class="hero-card" aria-label="Mekanisme pengakuan">
            <h2>Mekanisme pengakuan</h2>
            <dl>
                <dt>Transfer kredit</dt>
                <dd>Kesetaraan mata kuliah dari pendidikan tinggi sebelumnya.</dd>
                <dt>Perolehan kredit</dt>
                <dd>Asesmen atas bukti pembelajaran nonformal, informal, dan pengalaman kerja.</dd>
            </dl>
        </aside>
    </div>
</section>
<div class="shell page">
    <section class="section" id="persyaratan">
        <h2>Persyaratan pemohon</h2>
        <div class="grid">
            <article class="card">
                <h3>Latar pendidikan</h3>
                <ul>
                    <li>Lulusan D-III Teknik Listrik Bandara, Mekanikal, Teknik Bangunan dan Landasan, atau Teknologi Bandar Udara.</li>
                    <li>Lulusan D-III Teknik Sipil, Elektro, Mesin, atau Dirgantara dengan pengalaman kerja relevan minimal satu tahun.</li>
                </ul>
            </article>
            <article class="card">
                <h3>Dokumen yang disiapkan</h3>
                <p>Siapkan identitas, ijazah, transkrip, daftar riwayat hidup, dan bukti pembayaran pendaftaran. Untuk transfer kredit, siapkan silabus atau RPS asal. Untuk perolehan kredit, isi evaluasi diri dan siapkan portofolio bukti.</p>
            </article>
        </div>
    </section>
    <section class="section" id="jadwal">
        <h2>Jadwal RPL</h2>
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
    <section class="section" id="statistik">
        <h2>Statistik pendaftaran</h2>
        <p>Jumlah permohonan RPL yang dikirim pertama kali, menurut tahun.</p>
        <div class="metric-grid">
            @foreach ($annual as $year => $total)
                <div class="card"><strong>{{ $total }}</strong><p>{{ $year }}</p></div>
            @endforeach
        </div>
    </section>
    <section class="section">
        <h2>Alur pendaftaran</h2>
        @unless (\App\Models\RplApplication::registrationOpen())
            <p>Pendaftaran RPL sedang ditutup.</p>
        @endunless
        <ol class="steps">
            <li><strong>Buat akun dan isi formulir</strong><span>Lengkapi identitas, riwayat pendidikan, serta pilihan mata kuliah.</span></li>
            <li><strong>Lengkapi bukti dan kirim</strong><span>Unggah dokumen serta bukti pembayaran Rp200.000 sesuai pedoman, lalu kirim permohonan.</span></li>
            <li><strong>Pantau verifikasi dan asesmen</strong><span>Cek dasbor untuk perbaikan berkas dan tanggapi hasil pleno sebelum penetapan akhir.</span></li>
        </ol>
        <p>Pedoman menetapkan biaya asesmen Rp{{ number_format(\App\Models\RplApplication::ASSESSMENT_FEE, 0, ',', '.') }}. Ikuti petunjuk resmi kampus saat memasuki tahap asesmen.</p>
    </section>
</div>
@endsection
