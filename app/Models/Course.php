<?php

namespace App\Models;

use App\Http\Controllers\Admin\BtechFeeController;
use App\Http\Controllers\Admin\DiplomaController;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Course extends Model
{
    use SoftDeletes;
    protected $table = 'courses';
    protected $fillable = ['name', 'code', 'type'];

    public function feeItems()
    {
        return $this->hasMany(CourseFeeItem::class, 'course_id');
    }

    public function btech_fee()
    {
        return $this->hasMany(BtechFeeStructure::class, 'course_id');
    }

     public function diploma_fee()
    {
        return $this->hasMany(DiplomaRegularFee::class, 'course_id');
    }
      public function mba_fee()
    {
        return $this->hasMany(MBAFee::class, 'course_id');
    }
      public function plus_two_fee()
    {
        return $this->hasMany(PlusTwoFee::class, 'course_id');
    }

    public function student()
    {
        return $this->hasMany(Student::class, 'course_id');
    }

}
