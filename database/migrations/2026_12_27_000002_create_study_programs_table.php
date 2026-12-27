<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('study_programs', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('nama');
            $table->string('jenjang')->index();
            $table->string('gelar')->nullable();
            $table->unsignedInteger('lama_studi')->nullable();
            $table->unsignedInteger('sks')->nullable();
            $table->string('akreditasi')->nullable();
            $table->string('koordinator')->nullable();
            $table->text('deskripsi');
            $table->json('persyaratan')->nullable();
            $table->json('konsentrasi')->nullable();
            $table->json('prospek')->nullable();
            $table->boolean('is_published')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('study_programs');
    }
};
