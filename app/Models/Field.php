<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable(['sport_type', 'name', 'description', 'price_per_hour', 'status'])]
class Field extends Model
{
    use HasFactory;

    public const SPORT_FUTSAL = 'futsal';

    public const SPORT_BASKETBALL = 'basketball';

    public const SPORT_BADMINTON = 'badminton';

    public const SPORT_TYPES = [
        self::SPORT_FUTSAL => 'Futsal',
        self::SPORT_BASKETBALL => 'Basket',
        self::SPORT_BADMINTON => 'Badminton',
    ];

    public const STATUS_ACTIVE = 'active';

    public const STATUS_INACTIVE = 'inactive';

    public const STATUS_LABELS = [
        self::STATUS_ACTIVE => 'Aktif',
        self::STATUS_INACTIVE => 'Tidak Aktif',
    ];

    protected function casts(): array
    {
        return [
            'price_per_hour' => 'integer',
        ];
    }

    public function operationalSchedule(): HasOne
    {
        return $this->hasOne(OperationalSchedule::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_ACTIVE);
    }

    public function isActive(): bool
    {
        return $this->status === self::STATUS_ACTIVE;
    }

    public function sportLabel(): string
    {
        return self::SPORT_TYPES[$this->sport_type] ?? ucfirst($this->sport_type);
    }

    public function statusLabel(): string
    {
        return self::STATUS_LABELS[$this->status] ?? ucfirst($this->status);
    }

    public function formattedPrice(): string
    {
        return 'Rp '.number_format((int) $this->price_per_hour, 0, ',', '.');
    }
}
