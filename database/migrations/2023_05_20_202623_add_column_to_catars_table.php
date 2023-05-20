<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddColumnToCatarsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('catars', function (Blueprint $table) {
            $table->string('provinsi')->nullable()->after('id_wilayah');
            $table->string('kota')->nullable()->after('provinsi');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('catars', function (Blueprint $table) {
            //
        });
    }
}
