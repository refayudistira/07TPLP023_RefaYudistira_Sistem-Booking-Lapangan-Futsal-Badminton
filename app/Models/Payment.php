<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const STATUS_UNPAID = 'unpaid';
    public const STATUS_PENDING_VERIFICATION = 'pending_verification';
    public const STATUS_PAID = 'paid';
    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'booking_id',
        'payment_code',
        'amount',
        'bank_name',
        'account_name',
        'transfer_reference',
        'proof_path',
        'status',
        'rejection_reason',
        'verified_by',
        'verified_at',
        'uploaded_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'verified_at' => 'datetime',
            'uploaded_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID => 'Belum Bayar',
            self::STATUS_PENDING_VERIFICATION => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Lunas',
            self::STATUS_REJECTED => 'Ditolak',
            default => ucfirst($this->status),
        };
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_UNPAID => 'bg-amber-500/15 text-amber-400 border-amber-500/30',
            self::STATUS_PENDING_VERIFICATION => 'bg-sky-500/15 text-sky-400 border-sky-500/30',
            self::STATUS_PAID => 'bg-lime-400/15 text-lime-400 border-lime-400/30',
            self::STATUS_REJECTED => 'bg-rose-500/15 text-rose-400 border-rose-500/30',
            default => 'bg-slate-500/20 text-slate-300 border-slate-500/30',
        };
    }
}
