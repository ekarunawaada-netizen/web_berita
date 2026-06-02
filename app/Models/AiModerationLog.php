<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AiModerationLog extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'action', 'article_title', 'article_id', 'admin_id', 'reason', 'details', 'ip_address',
    ];

    protected function casts(): array
    {
        return [
            'details'    => 'array',
            'created_at' => 'datetime',
        ];
    }

    const CREATED_AT = 'created_at';
    const UPDATED_AT = null;

    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_id');
    }

    public function getActionLabelAttribute(): string
    {
        return match ($this->action) {
            'auto_published'   => '✅ Auto Published',
            'deleted_by_admin' => '🗑️ Deleted by Admin',
            'edited_by_admin'  => '✏️ Edited by Admin',
            'hidden_by_admin'  => '👁️ Hidden by Admin',
            'restored'         => '♻️ Restored',
            'fetch_error'      => '❌ Fetch Error',
            'ai_rewrite_error' => '🤖 AI Rewrite Error',
            default            => $this->action,
        };
    }
}
