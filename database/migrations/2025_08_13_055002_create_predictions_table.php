<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void {
        Schema::create('predictions', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->decimal('nilai_raport', 5, 2);
            $table->enum('ekstrakurikuler', ['Aktif','Tidak']);
            $table->decimal('kehadiran', 5, 2);
            $table->enum('hasil', ['Lulus','Tidak'])->nullable();
            $table->timestamps();
        });
    }

    public function down(): void {
        Schema::dropIfExists('predictions');
    }
};
