<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaturans', function (Blueprint $table) {
            $table->id();
            $table->string('site_name')->default('PSI Sulawesi Tengah');
            $table->string('logo_url')->nullable();
            $table->text('site_description')->nullable();
            $table->text('about_profile')->nullable();
            $table->text('about_vision')->nullable();
            $table->text('about_mission')->nullable();
            $table->string('socmed_facebook')->nullable();
            $table->string('socmed_instagram')->nullable();
            $table->string('socmed_twitter')->nullable();
            $table->string('socmed_youtube')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaturans');
    }
};
