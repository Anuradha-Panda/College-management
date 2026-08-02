<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VechileModel extends Model
{
     use SoftDeletes;
    protected $table = 'vechiles';
    protected $fillable = [
        'vehicle_no', 'vehicle_sl_no', 'total_seat'
    ];
}
