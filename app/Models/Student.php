<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;
    protected $table = 'students';
    protected $fillable = [
        'roll_no',
        'name',
        'mobile',
        'email',
        'category',
        'course_id',
        'branch',
        'academin_year',
        'image',
        'certificate_10th',
        'certificate_12th',
        'graduation_certificate',
        'mark_10th',
        'mark_12th',
        'mark_graduation',
        'course_type',
        'total_fee',
    ];

    public function branches()
    {
        return $this->belongsTo(Branch::class, 'branch');
    }
    public function courses()
    {
        return $this->belongsTo(Course::class, 'course_id');
    }
    public function academic()
    {
        return $this->belongsTo(AcademicYear::class, 'academin_year');
    }
}
