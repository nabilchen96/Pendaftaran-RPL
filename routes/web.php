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

//BACKEND
Route::group(['middleware' => 'auth'], function () {

    //DASHBOARD
    Route::get('/dashboard', 'App\Http\Controllers\DashboardController@index');
    Route::get('/pilihan-prodi', 'App\Http\Controllers\DashboardController@pilihanProdi');
    Route::get('/status-pendaftar', 'App\Http\Controllers\DashboardController@statusPendaftar');

    //USER
    Route::get('/user', 'App\Http\Controllers\UserController@index');
    Route::get('/data-user', 'App\Http\Controllers\UserController@data');
    Route::post('/store-user', 'App\Http\Controllers\UserController@store');
    Route::post('/update-user', 'App\Http\Controllers\UserController@update');
    Route::post('/delete-user', 'App\Http\Controllers\UserController@delete');

    //TAHUN AKADEMIK
    Route::get('/tahun', 'App\Http\Controllers\TahunAkademikController@index');
    Route::get('/data-tahun', 'App\Http\Controllers\TahunAkademikController@data');
    Route::post('/store-tahun', 'App\Http\Controllers\TahunAkademikController@store');
    Route::post('/update-tahun', 'App\Http\Controllers\TahunAkademikController@update');
    Route::post('/delete-tahun', 'App\Http\Controllers\TahunAkademikController@delete');

    //JADWAL
    Route::get('/prodi', 'App\Http\Controllers\ProdiController@index');
    Route::get('/data-prodi', 'App\Http\Controllers\ProdiController@data');
    Route::post('/store-prodi', 'App\Http\Controllers\ProdiController@store');
    Route::post('/update-prodi', 'App\Http\Controllers\ProdiController@update');
    Route::post('/delete-prodi', 'App\Http\Controllers\ProdiController@delete');

    //JADWAL
    Route::get('/jadwal', 'App\Http\Controllers\JadwalController@index');
    Route::get('/data-jadwal', 'App\Http\Controllers\JadwalController@data');
    Route::post('/store-jadwal', 'App\Http\Controllers\JadwalController@store');
    Route::post('/update-jadwal', 'App\Http\Controllers\JadwalController@update');
    Route::post('/delete-jadwal', 'App\Http\Controllers\JadwalController@delete');

    //DATA CATAR
    Route::get('/catar', 'App\Http\Controllers\CatarController@index');
    Route::get('/data-catar', 'App\Http\Controllers\CatarController@data');

    //BIODATA CATAR
    Route::post('/store-biodata-catar', 'App\Http\Controllers\CatarController@storeBiodata');

    //PENDIDIKAN CATAR
    Route::post('/store-pendidikan-catar', 'App\Http\Controllers\CatarController@storePendidikan');

    //DOKUMEN CATAR
    Route::post('/store-dokumen-catar', 'App\Http\Controllers\CatarController@storeDokumen');

    //VERIFIKASI BERKAS
    Route::get('/verifikasi-berkas', 'App\Http\Controllers\VerifikasiBerkasController@index');
    Route::get('/verifikasi-berkas/{id}', 'App\Http\Controllers\VerifikasiBerkasController@detail');

    Route::post('/update-verifikasi-berkas', 'App\Http\Controllers\VerifikasiBerkasController@update');
    Route::get('/verifikasi-berkas-ulang', 'App\Http\Controllers\VerifikasiBerkasController@verifikasiUlang');

    //DATA SELEKSI
    Route::get('/seleksi', 'App\Http\Controllers\seleksiController@index');
    Route::post('/update-seleksi', 'App\Http\Controllers\seleksiController@update');

    //INPUT NILAI
    Route::get('/penilaian', 'App\Http\Controllers\PenilaianController@index');
    Route::get('/rekap-penilaian', 'App\Http\Controllers\PenilaianController@detail');
    Route::post('/store-penilaian', 'App\Http\Controllers\PenilaianController@store');


    //PEMBAYRAN
    Route::get('/pembayaran', 'App\Http\Controllers\PembayaranController@index');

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
