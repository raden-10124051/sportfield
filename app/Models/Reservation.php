<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'reservation_code',
    'user_id',
    'field_id',
    'reservation_date',
    'start_time',
    'end_time',
    'duration_hours',
    'total_price',
    'status',
    'expires_at',
])]
class Reservation extends Model
{
    use HasFactory;

    public const STATUS_PENDING_PAYMENT = 'pending_payment';

    public const STATUS_CONFIRMED = 'confirmed';

    public const STATUS_CANCELLED = 'cancelled';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_LABELS = [
        self::STATUS_PENDING_PAYMENT => 'Menunggu Pembayaran',
        self::STATUS_CONFIRMED => 'Terkonfirmasi',
        self::STATUS_CANCELLED => 'Dibatalkan',
        self::STATUS_EXPIRED => 'Kedaluwarsa',
    ];

    protected function casts(): array
    {
        return [
            'reservation_date' => 'date',
            'duration_hours' => 'integer',
            'total_price' => 'integer',
            'expires_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function payment(): HasOne
    {
        return $this->hasOne(Payment::class);
    }

    /**
     * Scope reservations that currently block time slots.
     */
    public function scopeActiveSlotHolders(Builder $query): Builder
    {
        return $query->where(function (Builder $q): void {
            $q->where('status', self::STATUS_CONFIRMED)
                ->orWhere(function (Builder $pending): void {
                    $pending->where('status', self::STATUS_PENDING_PAYMENT)
                        ->where('expires_at', '>', now());
                });
        });
    }

    public function isPendingPayment(): bool
    {
        return $this->status === self::STATUS_PENDING_PAYMENT;
    }

    public function isExpiredByTime(): bool
    {
        return $this->isPendingPayment()
            && $this->expires_at !== null
            && $this->expires_at->isPast();
    }

    public function startHour(): int
    {
        return (int) substr($this->start_time, 0, 2);
    }

    public function endHour(): int
    {
        return (int) substr($this->end_time, 0, 2);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_CONFIRMED => 'bg-success',
            self::STATUS_PENDING_PAYMENT => 'bg-warning text-dark',
            self::STATUS_CANCELLED => 'bg-danger',
            self::STATUS_EXPIRED => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    public function formattedTotalPrice(): string
    {
        return 'Rp '.number_format($this->total_price, 0, ',', '.');
    }
}
