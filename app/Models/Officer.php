<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Officer extends Model
{
    protected $fillable = ['name', 'job_title', 'prison_id'];

    public function prison()
    {
        return $this->belongsTo(Prison::class);
    }
}
