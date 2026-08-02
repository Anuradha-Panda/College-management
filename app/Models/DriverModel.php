<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class DriverModel extends Model
{
    use SoftDeletes;
    protected $table = 'drivers';
    protected $fillable = [
        'name',
        'phone',
        'email',
        'license_number',
        'license_expiry',
        'address',
        'photo',
        'status',
        'assign_veichle_id'
    ];
}
