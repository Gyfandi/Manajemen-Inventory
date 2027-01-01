<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialKeluar extends Model
{
    protected $table = 'material_keluar';

    protected $fillable = [
        'material_id',
        'user_id',
        'tanggal',
        'jumlah',
        'harga_satuan',
        'total_harga',
        'keterangan',
    ];

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
