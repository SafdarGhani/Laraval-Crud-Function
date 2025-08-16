<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItEmployee extends Model
{
    protected $fillable = ['name', 'age', 'skills', 'address', 'designation'];
}
