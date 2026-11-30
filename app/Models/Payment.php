<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['reservation_id', 'payment_code', 'method', 'amount', 'status', 'paid_at'])]
class Payment extends Model
{
    use HasFactory;

    public const METHOD_QRIS = 'qris';

    public const METHOD_VIRTUAL_ACCOUNT = 'virtual_account';

    public const METHODS = [
        self::METHOD_QRIS => 'QRIS Simulasi',
        self::METHOD_VIRTUAL_ACCOUNT => 'Virtual Account Simulasi',
    ];

    public const STATUS_UNPAID = 'unpaid';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_EXPIRED = 'expired';

    public const STATUS_LABELS = [
        self::STATUS_UNPAID => 'Belum Dibayar',
        self::STATUS_PAID => 'Lunas (Paid)',
        self::STATUS_FAILED => 'Gagal',
        self::STATUS_EXPIRED => 'Kedaluwarsa',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'integer',
            'paid_at' => 'datetime',
        ];
    }

    public function reservation(): BelongsTo
    {
        return $this->belongsTo(Reservation::class);
    }

    public function methodLabel(): string
    {
        if (! $this->method) {
            return '-';
        }

        return self::METHODS[$this->method] ?? ucfirst($this->method);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function statusBadgeClass(): string
    {
        return match ($this->status) {
            self::STATUS_PAID => 'bg-success',
            self::STATUS_UNPAID => 'bg-warning text-dark',
            self::STATUS_FAILED => 'bg-danger',
            self::STATUS_EXPIRED => 'bg-secondary',
            default => 'bg-secondary',
        };
    }

    public function formattedAmount(): string
    {
        return 'Rp '.number_format($this->amount, 0, ',', '.');
    }

    public function simulatedVirtualAccountNumber(): string
    {
        return '8808'.str_pad((string) $this->reservation_id, 10, '0', STR_PAD_LEFT);
    }
}
