<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenilaianBuku extends Model
{
    protected $table = 'penilaian_buku';
    protected $fillable = ['buku_id', 'kriteria_id', 'nilai'];

    public function buku() { return $this->belongsTo(Buku::class, 'buku_id'); }
    public function kriteria() { return $this->belongsTo(Kriteria::class, 'kriteria_id'); }
}