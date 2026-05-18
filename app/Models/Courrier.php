<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Courrier extends Model
{
    protected $fillable = [
        'name',
        'level',
        'email',
        'phone',
        'address',
    ];
}
