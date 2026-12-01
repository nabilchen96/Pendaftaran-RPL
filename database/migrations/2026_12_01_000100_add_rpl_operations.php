<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class AddRplOperations extends Migration
{
    public function up()
    {
        Schema::create('rpl_schedule', function (Blueprint $table) {
            $table->string('stage')->primary();
            $table->date('opens_on');
            $table->date('closes_on');
            $table->text('note')->nullable();
        });

        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->timestamp('submitted_at')->nullable()->index();
            $table->string('virtual_account', 24)->nullable()->unique();
            $table->string('payment_bank', 80)->nullable();
            $table->date('payment_due_on')->nullable();
            $table->timestamp('payment_verified_at')->nullable();
            $table->foreignId('payment_verified_by')->nullable()->constrained('users');
            $table->text('payment_note')->nullable();
            $table->dateTime('assessment_at')->nullable();
            $table->string('assessment_location', 255)->nullable();
        });

        DB::table('rpl_applications')->where('status', '!=', 'draft')->select('id', 'history', 'created_at')
            ->chunkById(200, function ($applications) {
                foreach ($applications as $application) {
                    $first = collect(json_decode($application->history ?? '[]', true))->firstWhere('status', 'submitted');
                    DB::table('rpl_applications')->where('id', $application->id)
                        ->update(['submitted_at' => $first['at'] ?? $application->created_at]);
                }
            });
    }

    public function down()
    {
        Schema::table('rpl_applications', function (Blueprint $table) {
            $table->dropForeign(['payment_verified_by']);
            $table->dropIndex(['submitted_at']);
            $table->dropUnique(['virtual_account']);
            $table->dropColumn([
                'submitted_at', 'virtual_account', 'payment_bank', 'payment_due_on', 'payment_verified_at',
                'payment_verified_by', 'payment_note', 'assessment_at', 'assessment_location',
            ]);
        });
        Schema::dropIfExists('rpl_schedule');
    }
}
