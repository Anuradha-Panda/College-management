<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DiplomaRegularFee extends Model
{
   use SoftDeletes;
    protected $table = 'diploma_fee_structure';
    protected $fillable = [
        'course_id',
        'branch_id',
        'id_card',
        'anual_fee',
        'exam_fee',
        'back_paper_fee',
        'is_paper_wise',
        'certificate_fee',
        're_admission_fee',
        'form_fill_up_fee',
        'hostel_fee_sc_st',
        'hostel_fee_other',
    ];
    public function course()
    {
      return $this->belongsTo(Course::class,'course_id');
    }
    public function branch()
    {
      return $this->belongsTo(Branch::class,'branch_id');
    }
}
