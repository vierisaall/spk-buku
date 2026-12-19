<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('buku', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('penulis');
            $table->enum('kategori', ['Fiksi', 'Nonfiksi']);
            $table->string('genre');
            $table->integer('tahun_terbit');
            $table->decimal('harga', 12, 2); // C2 (Cost)
            $table->decimal('rating', 3, 2); // C3 (Benefit)
            $table->tinyInteger('kesulitan'); // C4 (Benefit: 1=Pemula, 2=Menengah, 3=Lanjutan)
            $table->string('sampul')->nullable();
            $table->text('sinopsis');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buku');
    }
};