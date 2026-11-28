<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Printer extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'ip_address',
        'model',
        'location',
        'cost_per_bw_page',
        'cost_per_color_page',
        'status',
        'last_seen_at',
    ];

    protected $casts = [
        'cost_per_bw_page' => 'decimal:2',
        'cost_per_color_page' => 'decimal:2',
        'last_seen_at' => 'datetime',
    ];

    public function printLogs(): HasMany
    {
        return $this->hasMany(PrintLog::class);
    }
}
