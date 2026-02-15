<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Site extends Model
{
    use HasFactory;

    protected $fillable = ['name'];

    public function users(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'user_sites');
    }

    public function dailyWorkforce(): HasMany
    {
        return $this->hasMany(DailyWorkforce::class);
    }

    public function siteTools(): HasMany
    {
        return $this->hasMany(SiteTool::class);
    }

    public function outgoingTransfers(): HasMany
    {
        return $this->hasMany(ToolTransfer::class, 'from_site_id');
    }

    public function incomingTransfers(): HasMany
    {
        return $this->hasMany(ToolTransfer::class, 'to_site_id');
    }

    public function todayWorkforce()
    {
        return $this->dailyWorkforce()->where('date', now()->toDateString())->first();
    }
}
