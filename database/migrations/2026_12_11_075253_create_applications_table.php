<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('applications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vacancy_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->text('cover_letter')->nullable();
            $table->string('cv_path');
            $table->string('status', 20)->default('Dikirim');
            $table->text('note')->nullable();
            $table->timestamps();

            $table->unique(['vacancy_id', 'user_id']); // satu pelamar hanya sekali per lowongan
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applications');
    }
};
