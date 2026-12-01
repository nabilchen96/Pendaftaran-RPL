# Portal Pendaftaran RPL Tipe A

Portal Laravel untuk Rekognisi Pembelajaran Lampau Program Sarjana Terapan Teknologi Rekayasa Bandar Udara, Politeknik Penerbangan Palembang.

## Menjalankan aplikasi

1. Pasang dependensi dari `composer.lock` pada lingkungan PHP yang kompatibel dengan Laravel 8 dan paket terkunci proyek ini.
2. Salin `.env.example` ke `.env`, atur koneksi basis data, lalu jalankan `php artisan key:generate` untuk instalasi baru.
3. Jalankan `php artisan migrate`. Migrasi RPL menambahkan tabel permohonan dan tidak mengubah baris Sipencatar lama.
4. Siapkan akun staf yang terpisah. Gunakan `php artisan rpl:role email@kampus.example "Asesor RPL"` untuk menetapkan peran akun staf yang sudah ada. Peran lainnya adalah `Panitia`, `Komite RPL`, `Direktur`, dan `Keuangan`. Akun `Admin` yang sudah ada dapat menjalankan tugas Panitia.
5. Isi tanggal buka dan tutup di `RPL_REGISTRATION_OPENS` dan `RPL_REGISTRATION_CLOSES` (format `YYYY-MM-DD`, WIB), serta petunjuk pembayaran resmi di `RPL_PAYMENT_INSTRUCTIONS`. Jika tanggal dikosongkan, pendaftaran tidak dibatasi tanggal.
6. Arahkan web root ke `public/`. Siapkan penyimpanan privat yang persisten di `storage/app/rpl`, dan sesuaikan batas unggahan PHP serta server untuk maksimal 10 MB per berkas dan hingga 80 MB untuk seluruh berkas dalam satu pengiriman.

Untuk pengembangan lokal, jalankan `php artisan serve`. Untuk menguji alur RPL secara terisolasi, jalankan `DB_CONNECTION=sqlite DB_DATABASE=:memory: php artisan test` dengan PDO SQLite aktif.

## Super Admin

Tetapkan peran ini pada akun staf yang sudah ada dengan `php artisan rpl:role email@kampus.example "Super Admin"`. Peran Admin biasa tetap menangani fungsi kepanitiaan dan pembayaran. Super Admin dapat menjalankan tahap asesmen, persetujuan Komite, dan penetapan Direktur melalui rincian pengelolaan. Gunakan **Buat akun pemohon** atau **Buka dasbor pemohon** untuk membantu pembuatan akun, pengisian dan pengiriman formulir, serta tanggapan hasil. Identitas akun Super Admin tercatat pada riwayat tahapan dan konfirmasi pembayaran.

## Jadwal, statistik, dan pembayaran

- Admin/Panitia mengelola jadwal melalui **Kelola jadwal**. Tanggal pendaftaran di dasbor menggantikan tanggal dari `.env` untuk pembukaan akun dan pengiriman pertama. Panitia bisa mengisi jadwal dan lokasi asesmen per pemohon saat menugaskan asesor.
- Jadwal tersedia setelah pengguna masuk. Dasbor staf menyediakan hitungan dan filter status sesuai hak akses.
- Admin/Keuangan mencatat VA pendaftaran yang sudah diterbitkan bank. Nomor, bank, nominal, dan tenggat tampil di dasbor pemohon. Keuangan mencocokkan bukti dengan mutasi dan mencatat hasilnya. Untuk pemohon dengan VA, pembayaran harus terverifikasi sebelum Panitia menugaskan asesor.
- Atur `RPL_REQUIRE_VA=true` untuk mewajibkan VA pada pengiriman pertama. Jika belum ada VA dan opsi ini nonaktif, pemohon tetap dapat mengunggah bukti pembayaran sesuai petunjuk kampus. Penerbitan VA dan rekonsiliasi otomatis memerlukan integrasi bank untuk program RPL.

## Alur dan referensi

- Persyaratan pendidikan, bukti pembayaran, dan pengiriman final mengacu pada **Pedoman RPL TRBU 2026**, Bab III–IV.
- Isian pemohon mengacu pada **Formulir Aplikasi RPL F02** dan **Formulir Evaluasi Diri RPL Tipe A TRBU**. Daftar riwayat hidup F07 dilampirkan sebagai berkas. Daftar mata kuliah bersumber dari FED TRBU tertanggal 27 November 2026. Indikator FED merupakan indikator orientasi yang perlu diselaraskan oleh prodi dengan CPMK/RPS yang disahkan.
- Tahapan staf mengikuti **SOP SIPENCATAR Jalur RPL Tipe A Prodi TRBU** dan **Lembar Kerja Asesor RPL TRBU**. Dasbor pemohon menampilkan hasil pleno, menyediakan tanggapan dan keberatan, serta menampilkan hasil akhir setelah Direktur mencatat referensi SK. Berita acara, surat tugas, dan SK resmi diterbitkan melalui proses administrasi kampus.
- Portal memfasilitasi unggah bukti pembayaran untuk diverifikasi Panitia. Detail rekening dan periode ditetapkan oleh pengelola kampus.

<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400"></a></p>

<p align="center">
<a href="https://travis-ci.org/laravel/framework"><img src="https://travis-ci.org/laravel/framework.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/d/total.svg" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/v/stable.svg" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://poser.pugx.org/laravel/framework/license.svg" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains over 1500 video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the Laravel [Patreon page](https://patreon.com/taylorotwell).

### Premium Partners

- **[Vehikl](https://vehikl.com/)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Cubet Techno Labs](https://cubettech.com)**
- **[Cyber-Duck](https://cyber-duck.co.uk)**
- **[Many](https://www.many.co.uk)**
- **[Webdock, Fast VPS Hosting](https://www.webdock.io/en)**
- **[DevSquad](https://devsquad.com)**
- **[OP.GG](https://op.gg)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
