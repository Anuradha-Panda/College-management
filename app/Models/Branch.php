<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Branch extends Model
{
    use SoftDeletes;
    protected $table = 'branches';
    protected $fillable = ['course_id','branch'];


    public function course()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }

    public function student()
    {
        return $this->hasMany(Student::class, 'branch');
    }
    public function fee()
    {
        return $this->hasMany(Branch::class, 'branch_id');
    }
}
