<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Publisher extends Model
{
    use SoftDeletes;
    protected $table = 'publisher';
    protected $fillable = [
        'publisher_name',
        'des'
    ];

    public function book()
    {
        return $this->hasMany(AddBook::class, 'publisher_id');
    }
}
