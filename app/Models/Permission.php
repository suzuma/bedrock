<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * Permission — permisos granulares por rol
 */
final class Permission extends BaseModel
{
    protected $table = 'szm_permissions';

    protected $fillable = ['name', 'label', 'group'];

    public function roles(): BelongsToMany
    {
        return $this->belongsToMany(
            Role::class,
            'szm_role_permissions'  // ← nombre completo con prefijo
        );
    }
}
