<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Item extends Model
{
    protected $fillable = ['name', 'code', 'image', 'category_id', 'stock'];

    /**
     * Relasi ke tabel Borrowing
     * Satu barang bisa dipinjam berkali-kali
     */
    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }

    /**
     * Relasi ke tabel Category (yang sudah kita buat sebelumnya)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}