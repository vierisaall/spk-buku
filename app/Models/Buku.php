<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'buku';

    protected $fillable = [
        'judul', 'penulis', 'kategori', 'genre', 'tahun_terbit',
        'harga', 'rating', 'kesulitan', 'sampul', 'sinopsis'
    ];

    public const GENRE_MAP = [
        'Fiksi' => [
            'Romansa',
            'Fantasi',
            'Fiksi Ilmiah (Sci-Fi)',
            'Misteri & Thriller',
            'Horor',
            'Fiksi Sejarah (Historical Fiction)',
            'Fiksi Realistis (Realistic Fiction)',
            'Fiksi Remaja (YA) & Anak',
            'Humor & Fanfiction',
        ],
        'Nonfiksi' => [
            'Pengembangan Diri & Motivasi',
            'Biografi, Otobiografi & Memoar',
            'Sejarah',
            'Sains Populer & Teknologi',
            'Psikologi & Filsafat',
            'Bisnis, Keuangan & Ekonomi',
            'Kriminal Nyata (True Crime)',
            'Buku Panduan, Kesehatan & Akademik',
        ],
    ];

    public function penilaian()
    {
        return $this->hasMany(PenilaianBuku::class, 'buku_id');
    }

    public function getLabelKesulitanAttribute(): string
    {
        return match ((int) $this->kesulitan) {
            1 => 'Pemula (Ringan)',
            2 => 'Menengah (Moderasi)',
            3 => 'Lanjutan (Mendalam)',
            default => 'Umum',
        };
    }
}