<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AreaManagment extends Model
{
   use SoftDeletes;
   protected $table = 'area_managements';
   protected $fillable = ['library_area', 'area_des'];

   public function shelves()
   {
      return $this->hasMany(ShelfManagment::class, 'area');
   }
}
