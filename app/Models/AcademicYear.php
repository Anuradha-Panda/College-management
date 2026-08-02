<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicYear extends Model
{
    use SoftDeletes;

    protected $fillable = ['name', 'start_date', 'end_date', 'status'];

    // public function classes()
    // {
    //     return $this->hasMany(SchoolClass::class, 'batch_id');
    // }

    public function student()
    {
        return $this->hasMany(Student::class, 'academin_year');
    }
}
