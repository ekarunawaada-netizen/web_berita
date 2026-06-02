<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements MustVerifyEmail
{
    use HasApiTokens, HasFactory, HasUuids, Notifiable, SoftDeletes;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'avatar_url',
        'bio',
        'google_id',
        'google_token',
        'google_refresh_token',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_enabled',
        'preferred_theme',
        'notification_preferences',
        'push_endpoint',
        'push_keys',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'google_token',
        'google_refresh_token',
        'two_factor_code',
        'push_keys',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at'       => 'datetime',
            'two_factor_expires_at'   => 'datetime',
            'two_factor_enabled'      => 'boolean',
            'notification_preferences' => 'array',
            'password'                => 'hashed',
        ];
    }

    // ==============================
    // ROLE HELPERS
    // ==============================

    public function isAdmin(): bool
    {
        return in_array($this->role, ['admin', 'super_admin']);
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === 'super_admin';
    }

    public function isJournalist(): bool
    {
        return $this->role === 'journalist';
    }

    public function isReader(): bool
    {
        return $this->role === 'reader';
    }

    // ==============================
    // 2FA HELPERS
    // ==============================

    public function generateTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = sprintf('%06d', random_int(100000, 999999));
        $this->two_factor_expires_at = now()->addMinutes(
            config('auth.two_factor_otp_expires_minutes', 10)
        );
        $this->save();
    }

    public function resetTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }

    public function isTwoFactorCodeValid(): bool
    {
        return $this->two_factor_code !== null
            && $this->two_factor_expires_at !== null
            && now()->lt($this->two_factor_expires_at);
    }

    // ==============================
    // RELATIONSHIPS
    // ==============================

    public function articles(): HasMany
    {
        return $this->hasMany(Article::class, 'author_id');
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(AuditLog::class);
    }

    public function subscriptions(): HasMany
    {
        return $this->hasMany(Subscription::class);
    }

    public function moderationActions(): HasMany
    {
        return $this->hasMany(AiModerationLog::class, 'admin_id');
    }

    // ==============================
    // ACCESSORS
    // ==============================

    public function getAvatarAttribute(): string
    {
        if ($this->avatar_url) {
            return $this->avatar_url;
        }
        // Default: Gravatar or initials avatar
        $name = urlencode($this->name);
        return "https://ui-avatars.com/api/?name={$name}&background=3b82f6&color=fff&size=128";
    }

    public function getRoleColorAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'text-purple-400',
            'admin'       => 'text-blue-400',
            'journalist'  => 'text-green-400',
            default       => 'text-gray-400',
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'super_admin' => 'Super Admin',
            'admin'       => 'Admin',
            'journalist'  => 'Jurnalis',
            default       => 'Pembaca',
        };
    }
}
