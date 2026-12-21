<?php

namespace App\Models;

use Database\Factories\DonationFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Donation extends Model
{
    /** @use HasFactory<DonationFactory> */
    use HasFactory;

    public const STATUS_PENDING = 'pending';

    public const STATUS_APPROVED = 'approved';

    public const STATUS_REJECTED = 'rejected';

    protected $fillable = [
        'name',
        'is_anonymous',
        'amount',
        'prayer',
        'prayer_count',
        'proof_path',
        'status',
        'source',
        'method',
        'note',
        'donated_at',
    ];

    protected function casts(): array
    {
        return [
            'is_anonymous' => 'boolean',
            'amount' => 'integer',
            'prayer_count' => 'integer',
            'donated_at' => 'date',
        ];
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function displayName(): string
    {
        if ($this->is_anonymous || blank($this->name)) {
            return 'Hamba Allah';
        }

        return $this->name;
    }

    public function isPending(): bool
    {
        return $this->status === self::STATUS_PENDING;
    }

    public function methodLabel(): string
    {
        return match ($this->method) {
            'qris' => 'QRIS',
            'manual' => 'Manual',
            default => 'Transfer',
        };
    }

    public function timeLabel(): string
    {
        $time = $this->created_at?->format('H:i') ?? '00:00';

        if ($this->donated_at->isToday()) {
            return "Hari ini, {$time}";
        }

        if ($this->donated_at->isYesterday()) {
            return "Kemarin, {$time}";
        }

        return $this->donated_at->translatedFormat('d M').", {$time}";
    }
}
