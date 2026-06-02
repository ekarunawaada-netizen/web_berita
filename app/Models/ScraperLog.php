<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ScraperLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'source_type', 'source_name', 'source_url', 'status',
        'articles_fetched', 'articles_published', 'articles_skipped',
        'error_message', 'duration_seconds',
    ];

    protected function casts(): array
    {
        return [
            'ran_at' => 'datetime',
        ];
    }

    const CREATED_AT = 'ran_at';
    const UPDATED_AT = null;
}
