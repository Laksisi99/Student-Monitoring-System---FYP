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
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->string('project_name');
            $table->unsignedBigInteger('club_id');
            $table->unsignedBigInteger('chairman_id');
            $table->unsignedBigInteger('vice_chairman_id');
            $table->unsignedBigInteger('secretary');
            $table->string('remarks')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('club_id')->references('id')->on('organizations');
            $table->foreign('chairman_id')->references('id')->on('users');
            $table->foreign('vice_chairman_id')->references('id')->on('users');
            $table->foreign('secretary')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
