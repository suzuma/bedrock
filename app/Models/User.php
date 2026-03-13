<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

final class User extends BaseModel
{

    protected $table = 'szm_users';

    protected $fillable = [
        'role_id',
        'name',
        'email',
        'password',
        'active',
    ];


    /* ------------------------------------------------------------------
     | Relaciones
     ------------------------------------------------------------------ */

    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }



    /* ------------------------------------------------------------------
     | Helpers de negocio
     ------------------------------------------------------------------ */

    public function isAdmin(): bool
    {
        return $this->role?->name === 'admin';
    }

    public function isLocked(): bool
    {
        return $this->locked_until !== null
            && $this->locked_until->isFuture();
    }

    public function verifyPassword(string $plain): bool
    {
        return password_verify($plain, $this->password);
    }
}