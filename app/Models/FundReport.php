<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FundReport extends Model
{
    public const ACTIVE = 'tercatat';
    public const CANCELLED = 'dibatalkan';

    protected $table = 'penyaluran_dana';

    protected $primaryKey = 'id_penyaluran';

    protected $fillable = [
        'id_program',
        'id_admin',
        'judul',
        'tanggal_penyaluran',
        'jumlah_dana',
        'keterangan',
        'tujuan_penyaluran',
        'metode',
        'dokumentasi',
        'file_bukti',
        'status',
        'alasan_batal',
        'cancelled_at',
        'cancelled_by',
    ];

    protected $casts = [
        'tanggal_penyaluran' => 'date',
        'cancelled_at' => 'datetime',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_admin');
    }

    public function canceller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cancelled_by', 'id_admin');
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
        return $this->metode === 'tunai' ? 'Tunai' : 'Transfer';
    }

    // ---- Compatibility accessors for Blade views ----
    public function getIdAttribute(): int
    {
        return (int) $this->attributes['id_penyaluran'];
    }

    public function getProgramIdAttribute(): int
    {
        return (int) ($this->attributes['id_program'] ?? 0);
    }

    public function getTitleAttribute(): string
    {
        return (string) ($this->attributes['judul'] ?? '');
    }

    public function getRecipientAttribute(): string
    {
        return (string) ($this->attributes['tujuan_penyaluran'] ?? '');
    }

    public function getMethodAttribute(): string
    {
        return (string) ($this->attributes['metode'] ?? 'transfer');
    }

    public function getDescriptionAttribute(): ?string
    {
        return $this->attributes['keterangan'] ?? null;
    }

    public function getAmountAttribute(): int
    {
        return (int) ($this->attributes['jumlah_dana'] ?? 0);
    }

    public function getSpentAtAttribute()
    {
        return $this->tanggal_penyaluran;
    }

    public function getPhotoPathAttribute(): ?string
    {
        return $this->attributes['dokumentasi'] ?? null;
    }

    public function getProofPathAttribute(): ?string
    {
        return $this->attributes['file_bukti'] ?? null;
    }

    public function getRecordedByAttribute(): ?int
    {
        return isset($this->attributes['id_admin']) ? (int) $this->attributes['id_admin'] : null;
    }

    public function getCancelReasonAttribute(): ?string
    {
        return $this->attributes['alasan_batal'] ?? null;
    }
}
