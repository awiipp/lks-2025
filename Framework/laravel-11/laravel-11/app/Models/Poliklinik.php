<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Poliklinik extends Model
{
    protected $table = 'poliklinik';

    protected $guarded = [];

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'pol_id', 'pol_id');
    }
}
