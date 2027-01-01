<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Supplier extends Model
{
    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }

    protected $fillable = [
        'nama_supplier',
        'telepon',
        'email',
        'alamat',
        'kontak_person',
    ];
}
