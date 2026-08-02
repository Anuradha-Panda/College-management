<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Agent extends Model
{
    use SoftDeletes;

    protected $fillable = [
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

    public function commissions()
    {
        return $this->hasMany(AgentCommission::class, 'agent_id');
    }
    public function course()
   {
      return $this->belongsTo(Course::class, 'course_id');
   }
    
}
