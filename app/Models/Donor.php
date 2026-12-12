<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Donor extends Model
{
    protected $table = 'donatur';

    protected $primaryKey = 'id_donatur';

    public $timestamps = false;

    protected $fillable = [
        'nama_donatur',
        'kontak',
        'identitas_donatur',
    ];

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class, 'id_donatur', 'id_donatur');
    }
}
