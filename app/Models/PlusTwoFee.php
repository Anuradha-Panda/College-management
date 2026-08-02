<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PlusTwoFee extends Model
{
  use SoftDeletes;
  protected $table = 'plus_two_fee_structure';
  protected $fillable = [
    'course_id',
    'id_card',
    'anual_fee',
    'exam_fee',
    'certificate_fee',
    're_admission_fee',
    'form_fill_up_fee',
    'hostel_fee'

  ];

  public function course()
  {
    return $this->belongsTo(Course::class, 'course_id');
  }
}
