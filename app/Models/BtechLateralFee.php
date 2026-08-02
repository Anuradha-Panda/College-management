<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class BtechLateralFee extends Model
{
    use SoftDeletes;
    protected $table = 'btech_lateral_fee';
    
    protected $fillable = [
        'course_id',
        'branch_id', 
        'id_card',   
        'lateral_anual_fee',
        'lateral_exam_fee',
        'lateral_is_paper_wise',
        'lateral_back_paper_fee',
        'lateral_certificate_fee',
        'lateral_re_admission_fee',
        'lateral_form_fill_up_fee',
        'lateral_hostel_fee_sc_st',
        'lateral_hostel_fee_other'
    ];
     public function fee()
    {
        return $this->belongsTo(BtechFeeStructure::class, 'course_id');
    }
}
