<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\Enums\UserStatus;
use Closure;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\DB;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Traits\HasRoles;

#[Fillable(['name', 'email', 'password', 'status'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable;

    protected $guard_name = 'web';

    /**
     * Default in-memory attribute values for new instances.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'status' => 'active',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'status' => UserStatus::class,
        ];
    }

    public function isActive(): bool
    {
        return $this->status === UserStatus::Active;
    }

    /**
     * Run a change that may remove a Super Admin, one at a time: the lock on
     * the role row makes a concurrent change wait, so two admins cannot both
     * pass isLastActiveSuperAdmin() and leave the CMS without one. The user
     * is reloaded after the lock is held.
     *
     * @template T
     *
     * @param  Closure(): T  $change
     * @return T
     */
    public function withSuperAdminLock(Closure $change): mixed
    {
        return DB::transaction(function () use ($change) {
            Role::query()->where('name', 'Super Admin')->where('guard_name', 'web')->lockForUpdate()->first();
            $this->refresh();

            return $change();
        });
    }

    /**
     * Whether suspending, demoting or deleting this user would leave the
     * CMS without an active Super Admin. Call inside withSuperAdminLock().
     */
    public function isLastActiveSuperAdmin(): bool
    {
        return $this->hasRole('Super Admin')
            && self::role('Super Admin')
                ->where('status', UserStatus::Active)
                ->whereKeyNot($this->getKey())
                ->doesntExist();
    }
}
