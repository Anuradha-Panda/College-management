<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CourseFeeItem extends Model
{
    use HasFactory;

    protected $table = 'course_fee_items';

    protected $fillable = [
        'course_id',
        'fee_type',
        'level',
        'branch',
        'academic_year',
        'item_name',
        'amount',
        'extra',
    ];

    // Automatically decode JSON from `extra`
    protected $casts = [
        'extra' => 'array',
    ];

    // Relationship: Fee belongs to one course
    public function course()
    {
        return $this->belongsTo(Course::class);
    }
}
