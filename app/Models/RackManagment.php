<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RackManagment extends Model
{
   use SoftDeletes;
   protected $table = 'rack_managments';
   protected $fillable = [
      'area',
      'rack',
      'des'
   ];
   public function shelves()
   {
      return $this->hasMany(ShelfManagment::class, 'rack');
   }
}
