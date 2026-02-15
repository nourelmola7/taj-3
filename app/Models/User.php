<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'username',
        'pin_hash',
        'role',
        'is_active',
    ];

    protected $hidden = [
        'pin_hash',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    const ROLE_ADMIN = 'admin';
    const ROLE_SITE_MANAGER = 'site_manager';

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isSiteManager(): bool
    {
        return $this->role === self::ROLE_SITE_MANAGER;
    }

    public function sites(): BelongsToMany
    {
        return $this->belongsToMany(Site::class, 'user_sites');
    }

    public function workforceLogs(): HasMany
    {
        return $this->hasMany(DailyWorkforce::class, 'created_by');
    }

    public function transfers(): HasMany
    {
        return $this->hasMany(ToolTransfer::class, 'created_by');
    }

    public function hasAccessToSite(int $siteId): bool
    {
        if ($this->isAdmin()) {
            return true;
        }
        return $this->sites()->where('sites.id', $siteId)->exists();
    }
}
