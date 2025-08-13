<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('training_samples', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                        // Aspek: NAMA
            $table->decimal('nilai_raport', 5, 2);         // Aspek: NILAI RAPORT (0-100)
            $table->enum('ekstrakurikuler', ['Aktif','Tidak']); // Aspek: EKSTRAKURIKULER
            $table->decimal('kehadiran', 5, 2);            // Aspek: KEHADIRAN (0-100 dalam %)
            $table->enum('label', ['Lulus','Tidak']);      // Label untuk data latih
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('training_samples');
    }
};
