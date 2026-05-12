<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    use HasFactory;
    public $fillable = ['parent_id', 'name','roles','sort_order'];


    /**
     * Get the index name for the model.
     *
     * @return string
     */
    public function childs() {
        return $this->hasMany(Category::class,'parent_id')->orderBy('sort_order', 'ASC');
    }
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    /**
     * A category can have many articles.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function articles()  {
        return $this->hasMany(Article::class,'category_id')->orderBy('sort_order', 'ASC');

    }
    public function articleTojeros()
    {
        return $this->hasMany(ArticleTojero::class, 'category_id')->orderBy('sort_order', 'ASC');
    }

}
