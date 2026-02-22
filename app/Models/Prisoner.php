<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prisoner extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'national_id',
        'prisoner_number',
        'prisoner_card_id',
        'phone_number',
        'date_of_birth',
        'is_active',
        'entry_date',
        'prison_id',
    ];


    public function prison()
    {
        return $this->belongsTo(Prison::class);
    }

    public function visits()
    {
        return $this->hasMany(Visit::class);
    }
    public function cases()
    {
        return $this->belongsToMany(CourtCase::class, 'prisoner_case');
    }
}
