<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProgramNews extends Model
{
    protected $table = 'berita_program';

    protected $primaryKey = 'id_berita';

    public $timestamps = false;

    protected $fillable = [
        'id_program',
        'id_admin',
        'judul_berita',
        'isi_berita',
        'tanggal_publikasi',
        'dokumentasi',
    ];

    protected $casts = [
        'tanggal_publikasi' => 'datetime',
    ];

    public function program(): BelongsTo
    {
        return $this->belongsTo(Program::class, 'id_program', 'id_program');
    }

    public function admin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_admin', 'id_admin');
    }
}
