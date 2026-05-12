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

    const ROLE_ADMIN    = 'admin';
    const ROLE_VENDEDOR = 'vendedor';
    const ROLE_GERENTE  = 'gerente';

    const ROLES = [
        self::ROLE_ADMIN    => 'Administrador',
        self::ROLE_VENDEDOR => 'Vendedor',
        self::ROLE_GERENTE  => 'Gerente',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isVendedor(): bool
    {
        return $this->role === self::ROLE_VENDEDOR;
    }

    public function isGerente(): bool
    {
        return $this->role === self::ROLE_GERENTE;
    }

    public function canManageInventory(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function canManageSales(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_VENDEDOR]);
    }

    public function canViewReports(): bool
    {
        return in_array($this->role, [self::ROLE_ADMIN, self::ROLE_GERENTE]);
    }

    public function getRoleLabelAttribute(): string
    {
        return self::ROLES[$this->role] ?? $this->role;
    }
}
