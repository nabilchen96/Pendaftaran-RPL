<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCatarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('catars', function (Blueprint $table) {
            $table->id();
            $table->string('no_pendaftaran');
            $table->string('nik');
            $table->string('no_va');
            $table->unsignedBigInteger('user_id');
            $table->string('tempat_lahir')->nullable();  
            $table->date('tanggal_lahir')->nullable();            
            $table->unsignedBigInteger('tahun_akademik_id');
            $table->unsignedBigInteger('agama')->nullable();
            $table->string('no_hp', 13)->nullable();
            $table->string('gol_darah', 1)->nullable();  
            $table->enum('jenis_kelamin', ['L', 'P'])->nullable();
            $table->string('id_wilayah', 6)->nullable();
            $table->string('kelurahan')->nullable();
            $table->string('jalan')->nullable();
            $table->unsignedInteger('RT')->nullable();
            $table->unsignedInteger('RW')->nullable();
            $table->unsignedInteger('kodepos')->nullable();

            $table->string('jenis_sekolah')->nullable();
            $table->string('asal_sekolah')->nullable();
            $table->string('kota_sekolah')->nullable();
            $table->string('tahun_lulus')->nullable();
            $table->integer('nilai_bhs_inggris')->nullable();
            $table->integer('nilai_mtk')->nullable();
            $table->integer('nilai_fisika')->nullable();
            $table->integer('nilai_skd')->nullable();
            $table->string('asal_jurusan')->nullable();
            $table->string('nomor_ijazah')->nullable();
            $table->integer('prodi_id');
            $table->text('alasan_memilih_prodi')->nullable();

            $table->integer('tahapan_id');
            $table->string('status_berkas')->nullable();
            $table->text('alasan_ditolak')->nullable();

            $table->timestamps();

            $table->foreign('tahun_akademik_id')->references('id')->on('tahun_akademiks');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('catars');
    }
}
