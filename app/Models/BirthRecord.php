<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BirthRecord extends Model
{
    protected $fillable = [
        'person_id',
        'date_of_birth',
        'place_of_birth',
        'father_name',
        'mother_name',
        'birth_certificate_number',
        'notes',
        'registered_by',
    ];

    public function person()
    {
        return $this->belongsTo(Person::class);
    }

    public function registeredBy()
    {
        return $this->belongsTo(User::class, 'registered_by');
    }

    protected function casts(): array
{
    return [
        'date_of_birth' => 'date',
    ];
}
}