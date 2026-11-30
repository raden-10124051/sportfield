<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['field_id', 'open_time', 'close_time', 'is_active'])]
class OperationalSchedule extends Model
{
    use HasFactory;

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function field(): BelongsTo
    {
        return $this->belongsTo(Field::class);
    }

    public function openHour(): int
    {
        return (int) substr($this->open_time, 0, 2);
    }

    public function closeHour(): int
    {
        return (int) substr($this->close_time, 0, 2);
    }
}
