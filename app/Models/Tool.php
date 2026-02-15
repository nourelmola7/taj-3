<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tool extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'has_qr',
    ];

    protected $casts = [
        'has_qr' => 'boolean',
    ];

    public function siteTools(): HasMany
    {
        return $this->hasMany(SiteTool::class);
    }

    public function transferItems(): HasMany
    {
        return $this->hasMany(ToolTransferItem::class);
    }
}
