<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VillageGroup extends Model
{
     protected $fillable = [
        'group_name',
        'description',
        'registered_by',
    ];

    public function clans()
{
    return $this->hasMany(Clan::class);
}
}
