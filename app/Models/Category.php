<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'description'];

// Relasi ke Item (untuk menghitung jumlah barang nanti)
public function items() {
    return $this->hasMany(Item::class);
}
}
