<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AgentCommission extends Model
{
   // use SoftDeletes;
   protected $fillable = ['agent_id', 'course_id', 'price'];
   
   public function course()
   {
      return $this->belongsTo(Course::class, 'course_id');
   }
}
