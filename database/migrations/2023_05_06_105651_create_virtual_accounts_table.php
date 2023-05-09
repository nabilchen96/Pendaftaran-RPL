<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVirtualAccountsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('virtual_accounts', function (Blueprint $table) {
            $table->id();
            
            $table->unsignedBigInteger('catar_id');
            $table->foreign('catar_id')->references('id')->on('catars');

            $table->string('tahapan_id');

            $table->string('status')->default('0');

            $table->string('bukti_bayar')->nullable();

            $table->date('tanggal_konfirmasi')->nullable();

            $table->date('tanggal_bayar')->nullable();

            $table->string('channel_pembayaran')->nullable();

            $table->integer('jumlah_pembayaran')->nullable();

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
        Schema::dropIfExists('virtual_accounts');
    }
}
