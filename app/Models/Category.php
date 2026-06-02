<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    use HasFactory;

    protected $fillable = [
        'name', 'slug', 'description', 'icon', 'color', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class);
    }

    public function publishedArticles(): HasMany
    {
        return $this->hasMany(Article::class)->published();
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('sort_order');
    }

    public function getColorClassAttribute(): string
    {
        return match ($this->color) {
            'blue'   => 'bg-blue-500/15 text-blue-400 border-blue-500/25',
            'red'    => 'bg-red-500/15 text-red-400 border-red-500/25',
            'green'  => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/25',
            'yellow' => 'bg-amber-500/15 text-amber-400 border-amber-500/25',
            'purple' => 'bg-purple-500/15 text-purple-400 border-purple-500/25',
            'orange' => 'bg-orange-500/15 text-orange-400 border-orange-500/25',
            default  => 'bg-gray-500/15 text-gray-400 border-gray-500/25',
        };
    }
}
