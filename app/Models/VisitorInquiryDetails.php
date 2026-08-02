<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VisitorInquiryDetails extends Model
{
   protected $fillable = ['inquiry_for', 'name', 'phone', 'email', 'address', 'description', 'enq_date'];

    public function classes()
    {
        return $this->hasMany(VisitorInquiry::class, '');
    } 
}
