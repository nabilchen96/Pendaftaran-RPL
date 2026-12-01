@extends('rpl.layout')
@section('title', 'Pendaftaran RPL Tipe A')

@section('content')
<section class="hero">
    <div class="shell hero-grid">
        <div>
            <h1>Pendaftaran RPL Tipe A Poltekbang Palembang</h1>
            <p>Rekognisi Pembelajaran Lampau untuk melanjutkan studi di Program Sarjana Terapan Teknologi Rekayasa Bandar Udara.</p>
            <div class="actions">
                @auth
                    <a class="button" href="{{ route('rpl.dashboard') }}">Buka dasbor</a>
                @else
                    <a class="button" href="{{ route('rpl.login') }}">Masuk</a>
                    @if (\App\Models\RplApplication::registrationOpen())
                        <a class="button gold" href="{{ route('rpl.register') }}">Daftar</a>
                    @endif
                @endauth
            </div>
            <p class="hero-resources"><a href="#persyaratan">Lihat persyaratan pendaftaran</a></p>
        </div>
        <figure class="campus-video">
            <iframe src="https://www.youtube.com/embed/aoFsFrABBZg"
                title="Video profil Politeknik Penerbangan Palembang" loading="lazy"
                referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>
            <figcaption><a href="https://www.youtube.com/watch?v=aoFsFrABBZg">Tonton profil kampus di YouTube</a></figcaption>
        </figure>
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
    <section class="section">
        <h2>Jalur pengakuan</h2>
        <div class="grid">
            <article class="card">
                <h3>Transfer kredit</h3>
                <p>Ajukan penyetaraan mata kuliah dari pendidikan tinggi sebelumnya berdasarkan transkrip dan silabus atau RPS asal.</p>
            </article>
            <article class="card">
                <h3>Perolehan kredit</h3>
                <p>Ajukan pengakuan pengalaman kerja atau pembelajaran nonformal dan informal dengan mengisi Formulir Evaluasi Diri dan menyertakan portofolio bukti.</p>
            </article>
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
