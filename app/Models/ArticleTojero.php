<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ArticleTojero extends Model
{
    use HasFactory;

    protected $table = 'article_tojero'; // Optional if table name differs

    protected $fillable = [
        'title', 'url', 'description', 'content', 'category_id', 'archive','sort_order'
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }
}

