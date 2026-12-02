<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Penyewaan extends Model
{
    protected $table = 'penyewaan';

    protected $primaryKey = 'id_sewa';

    public $timestamps = false;

    protected $guarded = [];

    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class, 'id_penghuni', 'id_penghuni');
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class, 'id_kamar', 'id_kamar');
    }

    public function tagihan(): HasMany
    {
        return $this->hasMany(Tagihan::class, 'id_sewa', 'id_sewa');
    }

    public function keluhan(): HasMany
    {
        return $this->hasMany(Keluhan::class, 'id_sewa', 'id_sewa');
    }
}
