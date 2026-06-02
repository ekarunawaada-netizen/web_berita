<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tag extends Model
{
    protected $fillable = ['name', 'slug', 'usage_count'];

    public function articles()
    {
        return $this->belongsToMany(Article::class, 'article_tag')->withTimestamps();
    }

    public function scopePopular($query, int $limit = 20)
    {
        return $query->orderByDesc('usage_count')->limit($limit);
    }
}
