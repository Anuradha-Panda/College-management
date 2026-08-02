<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ShelfManagment extends Model
{
    use SoftDeletes;
    protected $table = 'shelf_managments';
    protected $fillable = [
        'area',
        'rack',
        'shelf',
        'des'
    ];

    public function rackDetail()
    {
        return $this->belongsTo(RackManagment::class, 'rack');
    }

    public function areaDetails()
    {
        return $this->belongsTo(AreaManagment::class, 'area');
    }
    
}
