<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingRule extends Model
{
    use HasFactory;

    public const DAY_TYPE_ALL = 'all';
    public const DAY_TYPE_WEEKDAY = 'weekday';
    public const DAY_TYPE_WEEKEND = 'weekend';

    protected $fillable = [
        'court_id',
        'name',
        'day_type',
        'start_time',
        'end_time',
        'price_per_hour',
        'priority',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'integer',
            'priority' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function dayTypeLabel(): string
    {
        return match ($this->day_type) {
            self::DAY_TYPE_WEEKDAY => 'Hari Biasa (Senin–Jumat)',
            self::DAY_TYPE_WEEKEND => 'Akhir Pekan (Sabtu–Minggu)',
            default => 'Setiap Hari',
        };
    }
}
