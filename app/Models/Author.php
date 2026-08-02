<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Author extends Model
{
    use SoftDeletes;
    protected $table = 'authors';
    protected $fillable = [
        'author_name',
        'des'
    ];
    
    public function book()
    {
        return $this->hasMany(AddBook::class, 'author_id');
    }
}
