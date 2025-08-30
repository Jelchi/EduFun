<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name'];

    // RELASI: Category dengan Course (one to many)
    public function course()
    {
        return $this->hasMany(Course::class);
    }

    public function writer()
    {
        return $this->hasMany(Writer::class);
    }
}
