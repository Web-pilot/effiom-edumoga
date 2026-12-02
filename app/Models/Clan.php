<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Clan extends Model
{
    protected $fillable = [
        'clan_name',
        'village_group_id',
        'description',
        'registered_by',
    ];

    public function villageGroup()
    {
        return $this->belongsTo(VillageGroup::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function families(){
        return $this->hasMany(Family::class);
    }
}
