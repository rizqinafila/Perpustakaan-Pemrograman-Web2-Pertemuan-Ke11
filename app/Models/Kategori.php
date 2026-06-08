<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    use HasFactory;

    protected $table = 'kategori';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
        'icon',
        'warna',
    ];

    public function getNamaLengkapAttribute(): string
    {
        return $this->icon . ' ' . $this->nama_kategori;
    }

    public function scopeWarna($query, $warna)
    {
        return $query->where('warna', $warna);
    }
}