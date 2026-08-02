<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AddBook extends Model
{
    use SoftDeletes;
    protected $table = 'add_books';
    protected $fillable = [
        'title',
        'sub_title',
        'accession_no',
        'isbn',
        'author_id',
        'price',
        'delay_submission_fine',
        'lost_fine',
        'edition',
        'edition_year',
        'pages',
        'source_id',
        'category_id',
        'publisher_id',
        'area_id',
        'rack_id',
        'shelf_id',
        'image',
        'pdf',
        'pdf_link',
        'quantity',
        'availability'
    ];

    public function author()
    {
        return $this->belongsTo(Author::class, 'author_id');
    }
    public function publisher()
    {
        return $this->belongsTo(Publisher::class, 'publisher_id');
    }
    public function category()
    {
        return $this->belongsTo(Categorie::class, 'category_id');
    }
}
