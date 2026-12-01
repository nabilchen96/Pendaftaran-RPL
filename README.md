# Sipencatar dan Pendaftaran RPL

Sipencatar tetap dapat diakses dari `/`, dengan rute, basis data, jadwal, statistik, dan pembayaran yang sudah ada. Modul RPL Tipe A TRBU tersedia di `/rpl` melalui tautan **Pendaftaran RPL**. Peserta yang sudah memiliki akun Sipencatar bisa masuk dan memulai permohonan RPL dengan akun tersebut.

## Alur RPL

- **F02 Aplikasi RPL** mencakup identitas, pendidikan, pekerjaan, dan mata kuliah yang diajukan melalui transfer atau perolehan kredit.
- **FED TRBU** mencakup penilaian diri per indikator, catatan, serta daftar kode bukti yang dicocokkan dengan portofolio. Prodi perlu menyelaraskan indikator orientasi FED dengan CPMK/RPS yang disahkan.
- **F07 Daftar Riwayat Hidup** menyediakan isian riwayat dan lampiran F07 yang sudah ditandatangani.
- **Lampiran II hasil pleno** menampilkan hasil per mata kuliah serta sisa beban studi. Peserta menyetujui hasil atau mengajukan keberatan setelah membaca pernyataan.
- **Admin** yang sudah ada dapat mengerjakan semua tahap RPL, termasuk mengelola pembayaran, menetapkan jadwal, menjalankan asesmen, dan bertindak atas nama pemohon. Identitas pelaku tercatat pada riwayat permohonan dan konfirmasi pembayaran.

## Menjalankan modul

Pasang dependensi sesuai `composer.lock`, gunakan konfigurasi basis data Sipencatar yang sudah ada, lalu jalankan `php artisan migrate`. Migrasi menambahkan tabel RPL. Pertahankan web root di `public/` dan simpan lampiran privat RPL di `storage/app/rpl`. Atur batas unggah hingga 10 MB per berkas dan hingga 80 MB untuk satu pengiriman.

Periode dan petunjuk pembayaran diatur lewat dasbor dan variabel `RPL_*` di `.env.example`. Untuk RPL, petugas mencatat VA yang telah diterbitkan bank dan mencocokkan bukti pembayaran secara manual. Otomatisasi bank Sipencatar tetap menggunakan alur Sipencatar.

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
