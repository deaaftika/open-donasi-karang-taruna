<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Donation extends Model
{
    public const PENDING = 'Menunggu';
    public const VERIFIED = 'Berhasil';
    public const REJECTED = 'Ditolak';

    protected $table = 'donasi';

    protected $primaryKey = 'id_donasi';

    protected $fillable = [
        'kode_donasi',
        'id_donatur',
        'id_program',
        'nama_donatur_tampil',
        'is_anonim',
        'nominal',
        'metode_pembayaran',
        'pesan',
        'status_donasi',
        'alasan_tolak',
        'verified_by',
        'verified_at',
        'tanggal_donasi',
    ];

    protected $casts = [
        'is_anonim' => 'boolean',
        'verified_at' => 'datetime',
        'tanggal_donasi' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(function (Donation $donation) {
            if (empty($donation->kode_donasi)) {
                do {
                    $code = 'DON-' . now()->format('ymd') . '-' . Str::upper(Str::random(5));
                } while (static::where('kode_donasi', $code)->exists());
                $donation->kode_donasi = $code;
            }
            if (empty($donation->tanggal_donasi)) {
                $donation->tanggal_donasi = now();
            }
        });
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    public function donor(): BelongsTo
    {
        return $this->belongsTo(Donor::class, 'id_donatur', 'id_donatur');
    }

    public function paymentProof(): HasOne
    {
        return $this->hasOne(PaymentProof::class, 'id_donasi', 'id_donasi');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by', 'id_admin');
    }

    /** Donasi anonim tampil sebagai "Anonim" di tampilan publik. */
    public function getPublicNameAttribute(): string
    {
        return $this->is_anonim ? 'Anonim' : $this->donor_name;
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status_donasi) {
            self::VERIFIED => 'Terverifikasi',
            self::REJECTED => 'Ditolak',
            default => 'Menunggu verifikasi',
        };
    }

    public function getMethodLabelAttribute(): string
    {
        return config("donasi.methods.{$this->metode_pembayaran}.label", $this->metode_pembayaran);
    }

    public function getContactIsEmailAttribute(): bool
    {
        return filter_var($this->contact, FILTER_VALIDATE_EMAIL) !== false;
    }

    // ---- Compatibility accessors for Blade views ----
    public function getIdAttribute(): int
    {
        return (int) $this->attributes['id_donasi'];
    }

    public function getCodeAttribute(): string
    {
        return (string) ($this->attributes['kode_donasi'] ?? '');
    }

    public function getProgramIdAttribute(): int
    {
        return (int) ($this->attributes['id_program'] ?? 0);
    }

    public function getDonorNameAttribute(): string
    {
        return (string) ($this->donor?->nama_donatur ?? $this->attributes['nama_donatur_tampil'] ?? '');
    }

    public function getContactAttribute(): string
    {
        return (string) ($this->donor?->kontak ?? '');
    }

    public function getAmountAttribute(): int
    {
        return (int) ($this->attributes['nominal'] ?? 0);
    }

    public function getPaymentMethodAttribute(): string
    {
        return (string) ($this->attributes['metode_pembayaran'] ?? '');
    }

    public function getIsAnonymousAttribute(): bool
    {
        return (bool) ($this->attributes['is_anonim'] ?? false);
    }

    public function getMessageAttribute(): ?string
    {
        return $this->attributes['pesan'] ?? null;
    }

    public function getProofPathAttribute(): ?string
    {
        return $this->paymentProof?->file_bukti;
    }

    public function getStatusAttribute(): string
    {
        return match ($this->attributes['status_donasi'] ?? self::PENDING) {
            self::VERIFIED => 'terverifikasi',
            self::REJECTED => 'ditolak',
            default => 'menunggu',
        };
    }

    public function getRejectionReasonAttribute(): ?string
    {
        return $this->attributes['alasan_tolak'] ?? null;
    }
}
