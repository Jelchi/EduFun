<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    protected $fillable = ['name', 'desc', 'banner', 'date', 'article', 'writer_id', 'category_id'];

    // RELASI: Writer dengan Course (one to many)
    public function writer()
    {
        return $this->belongsTo(Writer::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}
