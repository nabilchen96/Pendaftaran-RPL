<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRplKelengkapanTable extends Migration
{
    public function up()
    {
        Schema::create('rpl_kelengkapan', function (Blueprint $table) {
            $table->foreignId('catar_id')->primary()->constrained('catars')->cascadeOnDelete();
            $table->json('biodata')->nullable();
            $table->json('pendidikan')->nullable();
            $table->json('dokumen')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rpl_kelengkapan');
    }
}
