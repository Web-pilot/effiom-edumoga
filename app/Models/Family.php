<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Family extends Model
{
    protected $fillable = [
        'family_name',
        'clan_id',
        'compound_name',
        'village_area',
        'description',
        'registered_by',
    ];

    public function clan()
    {
        return $this->belongsTo(Clan::class);
    }

    public function people()
    {
        return $this->hasMany(Person::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function family()
{
    return $this->belongsTo(Family::class);
}
}