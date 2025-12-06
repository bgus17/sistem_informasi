<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class News extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'slug',
        'isi',
        'gambar',
        'tanggal',
        'aktif',
    ];

    // Generate slug otomatis
    protected static function booted()
    {
        static::creating(function ($news) {
            $news->slug = Str::slug($news->judul);
        });
    }
}
