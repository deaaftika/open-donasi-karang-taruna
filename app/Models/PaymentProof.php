<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PaymentProof extends Model
{
    protected $table = 'bukti_pembayaran';

    protected $primaryKey = 'id_bukti';

    public $timestamps = false;

    protected $fillable = [
        'id_donasi',
        'file_bukti',
        'tanggal_upload',
    ];

    protected $casts = [
        'tanggal_upload' => 'datetime',
    ];

    public function donation(): BelongsTo
    {
        return $this->belongsTo(Donation::class, 'id_donasi', 'id_donasi');
    }
}
