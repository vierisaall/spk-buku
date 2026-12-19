<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('riwayat_rekomendasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('buku_terbaik_id')->constrained('buku')->cascadeOnDelete();
            $table->string('genre_pilihan');
            $table->tinyInteger('level_pilihan');
            $table->text('bobot_json');
            $table->decimal('skor_akhir', 8, 4);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_rekomendasi');
    }
};