<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Program extends Model
{
    public const STATUS_ACTIVE = 'Aktif';
    public const STATUS_FINISHED = 'Selesai';
    public const STATUS_CLOSED = 'Ditutup';

    protected $table = 'program_donasi';

    protected $primaryKey = 'id_program';

    protected $fillable = [
        'id_admin',
        'judul_program',
        'slug',
        'kategori',
        'deskripsi',
        'target_dana',
        'tanggal_mulai',
        'tanggal_selesai',
        'status_program',
        'gambar',
    ];

    protected static function booted(): void
    {
        static::creating(function (Program $program) {
            if (empty($program->slug)) {
                $program->slug = Str::slug($program->judul_program) . '-' . Str::lower(Str::random(5));
            }
            if (empty($program->id_admin)) {
                $program->id_admin = auth()->id() ?: (User::query()->value('id_admin') ?? 1);
            }
            if (empty($program->tanggal_mulai)) {
                $program->tanggal_mulai = now()->toDateString();
            }
        });
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_admin');
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'id_program', 'id_program');
    }

    /** Semua catatan penyaluran, termasuk yang dibatalkan (untuk admin). */
    public function fundReports(): HasMany
    {
        return $this->hasMany(FundReport::class, 'id_program', 'id_program')
            ->latest('tanggal_penyaluran')
            ->latest('id_penyaluran');
    }

    /** Hanya penyaluran yang berlaku (untuk tampilan publik dan perhitungan saldo). */
    public function activeFundReports(): HasMany
    {
        return $this->hasMany(FundReport::class, 'id_program', 'id_program')
            ->where('status', FundReport::ACTIVE)
            ->latest('tanggal_penyaluran')
            ->latest('id_penyaluran');
    }

    public function news(): HasMany
    {
        return $this->hasMany(ProgramNews::class, 'id_program', 'id_program')
            ->latest('tanggal_publikasi');
    }

    /** Dana terkumpul hanya dari donasi terverifikasi. */
    public function getCollectedAttribute(): int
    {
        if (array_key_exists('collected_sum', $this->attributes)) {
            return (int) $this->attributes['collected_sum'];
        }

        return (int) $this->donations()->where('status_donasi', Donation::VERIFIED)->sum('nominal');
    }

    public function getProgressAttribute(): int
    {
        if ($this->target_dana <= 0) {
            return 0;
        }

        return (int) min(100, round($this->collected / $this->target_dana * 100));
    }

    public function scopeWithCollected($query)
    {
        return $query->withSum(
            ['donations as collected_sum' => fn ($q) => $q->where('status_donasi', Donation::VERIFIED)],
            'nominal'
        );
    }

    public function getIsRunningAttribute(): bool
    {
        return $this->status_program === self::STATUS_ACTIVE;
    }

    // ---- Compatibility accessors for Blade views ----
    public function getIdAttribute(): int
    {
        return (int) $this->attributes['id_program'];
    }

    public function getTitleAttribute(): string
    {
        return (string) ($this->attributes['judul_program'] ?? '');
    }

    public function getCategoryAttribute(): string
    {
        return (string) ($this->attributes['kategori'] ?? '');
    }

    public function getDescriptionAttribute(): string
    {
        return (string) ($this->attributes['deskripsi'] ?? '');
    }

    public function getTargetAmountAttribute(): int
    {
        return (int) ($this->attributes['target_dana'] ?? 0);
    }

    public function getStatusAttribute(): string
    {
        return ($this->attributes['status_program'] ?? self::STATUS_ACTIVE) === self::STATUS_ACTIVE
            ? 'berjalan'
            : 'selesai';
    }

    public function getImagePathAttribute(): ?string
    {
        return $this->attributes['gambar'] ?? null;
    }
}
