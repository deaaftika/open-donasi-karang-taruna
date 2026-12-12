<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $table = 'admin';

    protected $primaryKey = 'id_admin';

    protected $fillable = [
        'nama_admin',
        'username',
        'email',
        'phone',
        'password',
        'is_admin',
        // Virtual English aliases accepted via mutators
        'name',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_admin' => 'boolean',
        ];
    }

    public function getIdAttribute(): int
    {
        return (int) $this->attributes['id_admin'];
    }

    public function getNameAttribute(): string
    {
        return (string) ($this->attributes['nama_admin'] ?? '');
    }

    public function setNameAttribute(?string $value): void
    {
        $this->attributes['nama_admin'] = $value ?? '';
    }
}
