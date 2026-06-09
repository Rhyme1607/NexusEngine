<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Applicant extends Model
{
    // These are the only columns allowed to be saved via an array
    protected $fillable = ['name', 'role', 'company'];
}
