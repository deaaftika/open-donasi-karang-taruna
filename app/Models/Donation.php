<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class Donation extends Model
{
    public const PENDING = 'menunggu';
    public const VERIFIED = 'terverifikasi';
    public const REJECTED = 'ditolak';

    protected $fillable = [
        'code', 'program_id', 'donor_name', 'contact', 'amount', 'payment_method',
        'is_anonymous', 'message', 'proof_path', 'status', 'rejection_reason',
        'verified_by', 'verified_at',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'verified_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Donation $donation) {
            if (empty($donation->code)) {
                do {
                    $code = 'DON-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
                } while (static::where('code', $code)->exists());
                $donation->code = $code;
            }
        });
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /** Donasi anonim tampil sebagai "Anonim" di tampilan publik (FR-14). */
    public function getPublicNameAttribute(): string
    {
        return $this->is_anonymous ? 'Anonim' : $this->donor_name;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            self::VERIFIED => 'Terverifikasi',
            self::REJECTED => 'Ditolak',
            default => 'Menunggu verifikasi',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        return config("donasi.methods.{$this->payment_method}.label", $this->payment_method);
    }

    public function getContactIsEmailAttribute(): bool
    {
        return filter_var($this->contact, FILTER_VALIDATE_EMAIL) !== false;
    }
}
