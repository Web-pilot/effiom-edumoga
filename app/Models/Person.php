<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = [
        'person_id',
        'first_name',
        'middle_name',
        'last_name',
        'gender',
        'date_of_birth',
        'family_name',
        'phone',
        'address',
        'photo',
        'notes',
        'registered_by',
        'genotype',
        'blood_group',
        'family_id',
        'father_id',
        'mother_id',
    ];

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    public function getFullNameAttribute()
    {
        return trim(
            "{$this->first_name} {$this->middle_name} {$this->last_name}"
        );
    }

    public function family()
{
    return $this->belongsTo(Family::class);
}

public function birthRecord()
{
    return $this->hasOne(BirthRecord::class);
}

public function deathRecord()
{
    return $this->hasOne(DeathRecord::class);
}


// Get this person's father
public function father()
{
    return $this->belongsTo(Person::class, 'father_id');
}

// Get this person's mother
public function mother()
{
    return $this->belongsTo(Person::class, 'mother_id');
}

// Get all people whose father is this person
public function childrenAsFather()
{
    return $this->hasMany(Person::class, 'father_id');
}

// Get all people whose mother is this person
public function childrenAsMother()
{
    return $this->hasMany(Person::class, 'mother_id');
}

}