<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class VehicleExpense extends Model
{
    use SoftDeletes;
    protected $table = 'vehicle_expenses';
    protected $fillable = ['vehicle_number', 'expense_amount', 'expense_reason', 'date', 'photo'];
}
