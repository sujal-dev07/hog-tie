<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Consultation extends Model
{
    protected $fillable = [
'name',
'company',
'email',
'phone',
'preferred_date',
'preferred_time',
'consultation_type',
'message'
];
}
