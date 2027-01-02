<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'kode_material',
        'nama_material',
        'kategori_id',
        'supplier_id',
        'stok',
        'satuan',
        'deskripsi',
    ];

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'kategori_id');
    }

    public function supplier(): BelongsTo
    {
        return $this->belongsTo(Supplier::class);
    }

    public function materialMasuk(): HasMany
    {
        return $this->hasMany(MaterialMasuk::class);
    }

    public function materialKeluar(): HasMany
    {
        return $this->hasMany(MaterialKeluar::class);
    }
}
