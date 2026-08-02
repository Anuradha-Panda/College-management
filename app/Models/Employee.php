<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Employee extends Model
{
    use SoftDeletes;
    protected $fillable = [
        'bput_faculty_id',
        'employee_id',
        'user_type',
        'name',
        'gender',
        'email',
        'phone',
        'altr_phone',
        'dob',
        'address',
        'qualification',
        'experience',
        'joining_date',
        'photo',
        'adhaar_number',
        'adhaar_photo',
        'pan_number',
        'pan_photo',
        'status',
    ];
}
