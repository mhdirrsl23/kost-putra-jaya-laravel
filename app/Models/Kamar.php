<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kamar extends Model
{
    protected $table = 'kamar';

    protected $primaryKey = 'id_kamar';

    public $incrementing = false;

    protected $keyType = 'string';

    public $timestamps = false;

    protected $guarded = [];

    public function inventaris(): HasMany
    {
        return $this->hasMany(Inventaris::class, 'id_kamar', 'id_kamar');
    }

    public function penyewaan(): HasMany
    {
        return $this->hasMany(Penyewaan::class, 'id_kamar', 'id_kamar');
    }

    public function getRouteKeyName(): string
    {
        return 'id_kamar';
    }
}
