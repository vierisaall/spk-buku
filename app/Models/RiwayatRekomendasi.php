<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RiwayatRekomendasi extends Model
{
    protected $table = 'riwayat_rekomendasi';
    protected $fillable = ['user_id', 'buku_terbaik_id', 'genre_pilihan', 'level_pilihan', 'bobot_json', 'skor_akhir'];

    public function user() { return $this->belongsTo(User::class); }
    public function bukuTerbaik() { return $this->belongsTo(Buku::class, 'buku_terbaik_id'); }
}