<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('prefix');
            $table->string('initials');
            $table->unsignedBigInteger('created_by');
            $table->unsignedBigInteger('updated_by');
            // REF
            $table->foreign('created_by')->references('id')->on('users');
            $table->foreign('updated_by')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('session_assessments', function (Blueprint $table) {
            $table->dropColumn('prefix');
            $table->dropColumn('initials');
            $table->dropForeign(['created_by']);
            $table->dropForeign(['updated_by']);
        });
    }
};
