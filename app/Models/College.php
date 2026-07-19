<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class College extends Model
{
    public function majors()
    {
        return $this->hasMany(Major::class);
    }
}
