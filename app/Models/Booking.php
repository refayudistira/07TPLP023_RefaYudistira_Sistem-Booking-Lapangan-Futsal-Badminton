<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_CONFIRMED = 'confirmed';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_EXPIRED = 'expired';

    public const BLOCKING_STATUSES = [
        self::STATUS_PENDING_PAYMENT,
        self::STATUS_PENDING_VERIFICATION,
        self::STATUS_CONFIRMED,
    ];

    protected $fillable = [
        'booking_code',
        'user_id',
        'court_id',
        'booking_date',
        'start_time',
        'end_time',
        'duration_hours',
        'subtotal',
        'total_amount',
        'status',
        'notes',
        'cancellation_reason',
        'cancelled_by',
        'cancelled_at',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'booking_date' => 'date',
            'duration_hours' => 'integer',
            'subtotal' => 'integer',
            'total_amount' => 'integer',
            'cancelled_at' => 'datetime',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function priceDetails(): HasMany
    {
        return $this->hasMany(BookingPriceDetail::class)->orderBy('slot_start');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class)->latest();
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
            self::STATUS_PENDING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_CONFIRMED => 'Dikonfirmasi',
            self::STATUS_COMPLETED => 'Selesai',
            self::STATUS_CANCELLED => 'Dibatalkan',
            self::STATUS_EXPIRED => 'Kedaluwarsa',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING_PAYMENT => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
            self::STATUS_PENDING_VERIFICATION => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
            self::STATUS_CONFIRMED => 'bg-lime-400/15 text-lime-400 border-lime-400/30',
            self::STATUS_COMPLETED => 'bg-emerald-500/15 text-emerald-400 border-emerald-500/30',
            self::STATUS_CANCELLED => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
            self::STATUS_EXPIRED => 'bg-slate-500/20 text-slate-400 border-slate-500/30',
            default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
        };
    }

    public function canUploadPayment(): bool
    {
        if (! in_array($this->status, [self::STATUS_PENDING_PAYMENT, self::STATUS_PENDING_VERIFICATION], true)) {
            return false;
        }

        $latest = $this->latestPayment;
        if ($this->status === self::STATUS_PENDING_PAYMENT) {
            return ! ($this->expires_at && $this->expires_at->isPast());
        }

        return $latest && $latest->status === Payment::STATUS_REJECTED;
    }

    public function canBeCancelledByCustomer(): bool
    {
        if ($this->status === self::STATUS_PENDING_PAYMENT) {
            return true;
        }

        if (! in_array($this->status, [self::STATUS_PENDING_VERIFICATION, self::STATUS_CONFIRMED], true)) {
            return false;
        }

        $startDateTime = Carbon::parse($this->booking_date->format('Y-m-d').' '.$this->start_time);
        $cutoffHours = (int) config('courtease.cancellation_cutoff_hours', 6);

        return now()->lte($startDateTime->copy()->subHours($cutoffHours));
    }

    public function isExpired(): bool
    {
        return $this->status === self::STATUS_EXPIRED
            || ($this->status === self::STATUS_PENDING_PAYMENT && $this->expires_at && $this->expires_at->isPast());
    }
}
