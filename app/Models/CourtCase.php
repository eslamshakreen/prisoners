<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CourtCase extends Model
{
    //
    protected $fillable = ['case_number', 'court_name', 'crime_type', 'opened_at'];

    public function prisoners()
    {
        return $this->belongsToMany(Prisoner::class, 'prisoner_case');
    }
}
