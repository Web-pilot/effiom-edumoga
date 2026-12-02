<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeathRecord extends Model
{
    protected $fillable = [
        'person_id',
        'date_of_death',
        'place_of_death',
        'cause_of_death',
        'burial_date',
        'burial_location',
        'death_certificate_number',
        'notes',
        'registered_by',
    ];

    protected function casts(): array
    {
        return [
            'date_of_death' => 'date',
            'burial_date' => 'date',
        ];
    }

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }
}