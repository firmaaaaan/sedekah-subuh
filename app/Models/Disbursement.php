<?php

namespace App\Models;

use Database\Factories\DisbursementFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disbursement extends Model
{
    /** @use HasFactory<DisbursementFactory> */
    use HasFactory;

    protected $fillable = [
        'disbursed_at',
        'amount',
        'description',
        'photo_path',
    ];

    protected function casts(): array
    {
        return [
            'disbursed_at' => 'date',
            'amount' => 'integer',
        ];
    }
}
