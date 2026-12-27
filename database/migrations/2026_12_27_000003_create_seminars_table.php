<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seminars', function (Blueprint $table) {
            $table->id();
            $table->foreignId('study_program_id')->constrained()->cascadeOnDelete();
            $table->string('slug')->unique();
            $table->string('judul');
            $table->string('jenis')->index();
            $table->string('pemateri');
            $table->string('moderator')->nullable();
            $table->dateTime('waktu')->index();
            $table->string('lokasi');
            $table->string('tautan_daring')->nullable();
            $table->text('deskripsi');
            $table->text('abstrak')->nullable();
            $table->json('penguji')->nullable();
            $table->string('status')->default('terjadwal')->index();
            $table->boolean('is_published')->default(true);
            $table->timestamps();

            $table->index(['is_published', 'status', 'waktu']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('seminars');
    }
};
