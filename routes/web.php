<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//LOGIN
Route::get('/login', 'App\Http\Controllers\AuthController@login')->name('login');
Route::get('/', function(){

    return view('frontend.landing');
});
Route::post('/loginProses', 'App\Http\Controllers\AuthController@loginProses');

//REGISTER
Route::get('/register', 'App\Http\Controllers\AuthController@register');
Route::post('/registerProses', 'App\Http\Controllers\AuthController@registerProses');

Route::get('/upload', 'App\Http\Controllers\UploadTXTController@uploadVA');
Route::get('/get-notif', 'App\Http\Controllers\UploadTXTController@getNotif');
Route::get('/baca-file', 'App\Http\Controllers\UploadTXTController@bacaFile');

Route::get('/pilihan-prodi', 'App\Http\Controllers\DashboardController@pilihanProdi');

Route::get('/statistik-pendaftar-tahunan', 'App\Http\Controllers\DashboardController@statistikPendaftarTahunan');

//BACKEND
Route::group(['middleware' => 'auth'], function () {

    //LOG
    Route::get('logs', [\Rap2hpoutre\LaravelLogViewer\LogViewerController::class, 'index']);

    //DASHBOARD
    Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index');
    Route::get('/status-pendaftar', 'App\Http\Controllers\DashboardController@statusPendaftar');
    Route::get('/statistik-pendaftar', 'App\Http\Controllers\DashboardController@statistikPendaftar');
    Route::get('/statistik-wilayah-pendaftar', 'App\Http\Controllers\DashboardController@wilayahPendaftar');

    //USER
    Route::get('/user', 'App\Http\Controllers\UserController@index')->middleware('checkRole:Admin');
    Route::get('/data-user', 'App\Http\Controllers\UserController@data')->middleware('checkRole:Admin');
    Route::post('/store-user', 'App\Http\Controllers\UserController@store')->middleware('checkRole:Admin');
    Route::post('/update-user', 'App\Http\Controllers\UserController@update')->middleware('checkRole:Admin');
    Route::post('/delete-user', 'App\Http\Controllers\UserController@delete')->middleware('checkRole:Admin');

    //TAHUN AKADEMIK
    Route::get('/tahun', 'App\Http\Controllers\TahunAkademikController@index')->middleware('checkRole:Admin');
    Route::get('/data-tahun', 'App\Http\Controllers\TahunAkademikController@data')->middleware('checkRole:Admin');
    Route::post('/store-tahun', 'App\Http\Controllers\TahunAkademikController@store')->middleware('checkRole:Admin');
    Route::post('/update-tahun', 'App\Http\Controllers\TahunAkademikController@update')->middleware('checkRole:Admin');
    Route::post('/delete-tahun', 'App\Http\Controllers\TahunAkademikController@delete')->middleware('checkRole:Admin');

    //TAHUN AKADEMIK
    Route::get('/gelombang', 'App\Http\Controllers\GelombangController@index')->middleware('checkRole:Admin');
    Route::get('/data-gelombang', 'App\Http\Controllers\GelombangController@data')->middleware('checkRole:Admin');
    Route::post('/store-gelombang', 'App\Http\Controllers\GelombangController@store')->middleware('checkRole:Admin');
    Route::post('/update-gelombang', 'App\Http\Controllers\GelombangController@update')->middleware('checkRole:Admin');
    Route::post('/delete-gelombang', 'App\Http\Controllers\GelombangController@delete')->middleware('checkRole:Admin');


    //PRODI
    Route::get('/prodi', 'App\Http\Controllers\ProdiController@index')->middleware('checkRole:Admin');
    Route::get('/data-prodi', 'App\Http\Controllers\ProdiController@data')->middleware('checkRole:Admin');
    Route::post('/store-prodi', 'App\Http\Controllers\ProdiController@store')->middleware('checkRole:Admin');
    Route::post('/update-prodi', 'App\Http\Controllers\ProdiController@update')->middleware('checkRole:Admin');
    Route::post('/delete-prodi', 'App\Http\Controllers\ProdiController@delete')->middleware('checkRole:Admin');

    //JADWAL
    Route::get('/jadwal', 'App\Http\Controllers\JadwalController@index');
    Route::get('/data-jadwal', 'App\Http\Controllers\JadwalController@data');
    Route::post('/store-jadwal', 'App\Http\Controllers\JadwalController@store');
    Route::post('/update-jadwal', 'App\Http\Controllers\JadwalController@update');
    Route::post('/delete-jadwal', 'App\Http\Controllers\JadwalController@delete');

    //DATA CATAR
    Route::get('/catar', 'App\Http\Controllers\RplKelengkapanController@show')->name('rpl.kelengkapan');
    Route::get('/catar/kelengkapan/{catar}', 'App\Http\Controllers\RplKelengkapanController@show')->name('rpl.kelengkapan.review');
    Route::post('/catar/kelengkapan/{catar}/{tab}', 'App\Http\Controllers\RplKelengkapanController@save')->name('rpl.kelengkapan.save');
    Route::get('/catar/kelengkapan/{catar}/dokumen/{key}', 'App\Http\Controllers\RplKelengkapanController@download')->name('rpl.kelengkapan.download');
    Route::get('/data-catar', 'App\Http\Controllers\CatarController@data');
    Route::get('/kartu-peserta/{id}', 'App\Http\Controllers\CatarController@kartuPeserta');

    //BIODATA CATAR
    Route::post('/store-biodata-catar', 'App\Http\Controllers\CatarController@storeBiodata');

    //PENDIDIKAN CATAR
    Route::post('/store-pendidikan-catar', 'App\Http\Controllers\CatarController@storePendidikan');

    //DOKUMEN CATAR
    Route::post('/store-dokumen-catar', 'App\Http\Controllers\CatarController@storeDokumen');

    //VERIFIKASI BERKAS
    Route::get('/verifikasi-berkas', 'App\Http\Controllers\VerifikasiBerkasController@index')->middleware('checkRole:Admin,Panitia');
    Route::get('/verifikasi-berkas/{catar}', 'App\Http\Controllers\RplKelengkapanController@show')->middleware('checkRole:Admin,Panitia')->name('rpl.kelengkapan.detail');

    Route::post('/update-verifikasi-berkas', 'App\Http\Controllers\VerifikasiBerkasController@update')->middleware('checkRole:Admin,Panitia');
    Route::get('/verifikasi-berkas-ulang', 'App\Http\Controllers\VerifikasiBerkasController@verifikasiUlang');

    //DATA SELEKSI
    Route::get('/seleksi', 'App\Http\Controllers\SeleksiController@index')->middleware('checkRole:Admin,Panitia');
    Route::post('/update-seleksi', 'App\Http\Controllers\SeleksiController@update')->middleware('checkRole:Admin,Panitia');

    //INPUT NILAI
    Route::get('/penilaian', 'App\Http\Controllers\PenilaianController@index')->middleware('checkRole:Admin,Panitia');
    Route::get('/rekap-penilaian', 'App\Http\Controllers\PenilaianController@detail')->middleware('checkRole:Admin,Panitia');
    Route::post('/store-penilaian', 'App\Http\Controllers\PenilaianController@store')->middleware('checkRole:Admin,Panitia');


    //PEMBAYRAN
    Route::get('/pembayaran', 'App\Http\Controllers\PembayaranController@index');
    Route::get('/statistik-pembayaran', 'App\Http\Controllers\PembayaranController@statistikPembayar');

    //AKTIVASI VA
    Route::get('/aktivasi-va/{id}', 'App\Http\Controllers\PembayaranController@aktivasiVA');

    //STORE BUKTI BAYAR
    Route::post('/store-bukti-bayar', 'App\Http\Controllers\PembayaranController@storeBuktiBayar');

    //KONFIRMASI PEMBAYARAN
    Route::post('/store-konfirmasi-pembayaran', 'App\Http\Controllers\PembayaranController@storeKonfirmasiPembayaran');

});

//LOGOUT
Route::get('/logout', function () {
    Auth::logout();
    return redirect('login');
})->name('logout');
