<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'isbn',
        'judul',
        'penulis',
        'penerbit',
        'tahun_terbit',
        'jumlah',
        'stok',
        'lokasi_rak',
        'deskripsi',
    ];

    protected $casts = [
        'tahun_terbit' => 'integer',
        'jumlah' => 'integer',
        'stok' => 'integer',
    ];

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function borrowings(): HasMany
    {
        return $this->hasMany(Borrowing::class);
    }
}
