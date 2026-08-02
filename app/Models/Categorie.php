<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Categorie extends Model
{
    use SoftDeletes;
    protected $table = 'categories';
    protected $fillable = [
        'category_name',       
    ];

    public function book()
    {
        return $this->hasMany(AddBook::class, 'category_id');
    }
}
