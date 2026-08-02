<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class EmployeeAttendance extends Model
{
    use SoftDeletes;
     protected $fillable = [
        'employee_id',
        'user_type',
        'status'
    ];
}
