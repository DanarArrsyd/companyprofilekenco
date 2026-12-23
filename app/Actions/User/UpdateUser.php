<?php

namespace App\Actions\User;

use App\Models\User;
use App\Services\ActivityLogService;
use Illuminate\Validation\ValidationException;

class UpdateUser
{
    public function __construct(
        private readonly ActivityLogService $activityLog,
    ) {}

    /**
     * @throws ValidationException when the change would leave the system
     *                             without an active Super Admin.
     */
    public function handle(User $user, array $data): User
    {
        return $user->withSuperAdminLock(function () use ($user, $data) {
            $roles = $data['roles'] ?? [];

            if (! in_array('Super Admin', $roles, true) && $user->isLastActiveSuperAdmin()) {
                throw ValidationException::withMessages(['roles' => 'The system must keep at least one active Super Admin.']);
            }

            $user->update([
                'name' => $data['name'],
                'email' => $data['email'],
            ]);

            $user->syncRoles($roles);

            $this->activityLog->record('user.updated', $user, ['name' => $user->name, 'email' => $user->email]);

            return $user->fresh();
        });
    }
}
