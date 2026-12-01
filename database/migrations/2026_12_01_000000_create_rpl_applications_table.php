<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateRplApplicationsTable extends Migration
{
    public function up()
    {
        Schema::create('rpl_applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained();
            $table->foreignId('assessor_id')->nullable()->constrained('users');
            $table->string('status')->default('draft')->index();
            $table->json('details')->nullable();
            $table->json('documents')->nullable();
            $table->json('assessment')->nullable();
            $table->json('history')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('rpl_applications');
    }
}
