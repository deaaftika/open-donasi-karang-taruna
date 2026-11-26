<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundReport extends Model
{
    public const ACTIVE = 'tercatat';
    public const CANCELLED = 'dibatalkan';

    protected $fillable = [
        'program_id', 'title', 'recipient', 'method', 'description', 'amount', 'spent_at',
        'photo_path', 'proof_path', 'recorded_by', 'status',
        'cancel_reason', 'cancelled_at', 'cancelled_by',
    ];

    protected $casts = [
        'spent_at' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by');
    }

    public function scopeActive($query)
    {
        return $query->where('status', self::ACTIVE);
    }

    public function getIsCancelledAttribute(): bool
    {
        return $this->status === self::CANCELLED;
    }

    public function getMethodLabelAttribute(): string
    {
        return $this->method === 'tunai' ? 'Tunai' : 'Transfer';
    }
}