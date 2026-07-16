<?php

declare(strict_types=1);

namespace App\Models\Tenant;

use App\Notifications\TenantResetPasswordNotification;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

/**
 * A user that belongs to ONE tenant, stored in that tenant's own database.
 * Not to be confused with App\Models\User (central super admins).
 */
class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    /**
     * Laravel calls this instead of the framework default whenever
     * Password::broker('tenants')->sendResetLink(...) fires — keeps the
     * reset link scoped to this tenant's own domain.
     */
    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new TenantResetPasswordNotification($token));
    }
}
