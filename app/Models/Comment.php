<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Comment extends Model
{
    protected $fillable = ['username', 'body', 'blog_id'];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
}
