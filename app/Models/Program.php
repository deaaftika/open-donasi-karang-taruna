<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    protected $fillable = ['title', 'slug', 'category', 'description', 'target_amount', 'status', 'image_path'];

    protected static function booted(): void
    {
        static::creating(function (Program $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->title) . '-' . Str::lower(Str::random(5));
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    /** Semua catatan penyaluran, termasuk yang dibatalkan (untuk admin). */
    public function fundReports(): HasMany
    {
        return $this->hasMany(FundReport::class)->latest('spent_at')->latest('id');
    }

    /** Hanya penyaluran yang berlaku (untuk tampilan publik dan perhitungan saldo). */
    public function activeFundReports(): HasMany
    {
        return $this->hasMany(FundReport::class)
            ->where('status', FundReport::ACTIVE)
            ->latest('spent_at')
            ->latest('id');
    }

    /** Dana terkumpul hanya dari donasi terverifikasi (FR-11). */
    public function getCollectedAttribute(): int
    {
        if (array_key_exists('collected_sum', $this->attributes)) {
            return (int) $this->attributes['collected_sum'];
        }

        return (int) $this->donations()->where('status', Donation::VERIFIED)->sum('amount');
    }

    public function getProgressAttribute(): int
    {
        if ($this->target_amount <= 0) {
            return 0;
        }

        return (int) min(100, round($this->collected / $this->target_amount * 100));
    }

    public function scopeWithCollected($query)
    {
        return $query->withSum(
            ['donations as collected_sum' => fn ($q) => $q->where('status', Donation::VERIFIED)],
            'amount'
        );
    }

    public function getIsRunningAttribute(): bool
    {
        return $this->status === 'berjalan';
    }
}