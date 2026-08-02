<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseSource extends Model
{
    use SoftDeletes;
    protected $table = 'purchase_sources';
    protected $fillable = [
        'source_name', 'source_des'
    ];
}
