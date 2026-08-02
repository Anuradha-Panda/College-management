<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VisitorInquiry extends Model
{
     use HasFactory;
    protected $table='visitor_inquiries';
    protected $fillable=['id', 'inquiry_for'];
}
