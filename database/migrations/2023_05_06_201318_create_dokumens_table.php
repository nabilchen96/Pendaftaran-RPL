<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDokumensTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('catar_id');
            $table->foreign('catar_id')->references('id')->on('catars');

            $table->string('ijazah')->nullable();

            $table->string('akte_kelahiran')->nullable();

            $table->string('ktp')->nullable();

            $table->string('kartu_keluarga')->nullable();

            $table->string('transkrip_nilai')->nullable();

            $table->string('sk_belum_menikah')->nullable();

            $table->string('sp_taruna')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('dokumens');
    }
}
