<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DailyWorkforce extends Model
{
    use HasFactory;

    protected $table = 'daily_workforce';

    protected $fillable = [
        'site_id',
        'date',
        'workers_count',
        'craftsmen_count',
        'created_by',
    ];

    protected $casts = [
        'date' => 'date',
        'workers_count' => 'integer',
        'craftsmen_count' => 'integer',
    ];

    public function site(): BelongsTo
    {
        return $this->belongsTo(Site::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
