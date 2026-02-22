<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = ['visitor_name', 'relation', 'visited_at', 'prisoner_id'];

    public function prisoner()
    {
        return $this->belongsTo(Prisoner::class);
    }
}
