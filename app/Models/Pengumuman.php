<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $primaryKey = 'id';

    public $timestamps = false;

    protected $guarded = [];
}
