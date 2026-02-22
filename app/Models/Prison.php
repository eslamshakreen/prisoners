<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Prison extends Model
{
    //
    protected $fillable = ['name', 'city'];


    public function prisoners()
    {
        return $this->hasMany(Prisoner::class);
    }
}
