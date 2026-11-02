<?php

namespace App\Policies;

use App\Models\User;
use App\Permissions\V1\Abilities;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;

class UserPolicy
{
    private function getAbilities(): array
    {
        $abilities = JWTAuth::parseToken()
            ->getPayload()
            ->get('abilities') ?? [];

        return is_array($abilities) ? $abilities : [];
    }

    /**
     * Check if the logged-in user can create users.
     */
    public function store(User $user): bool
    {
        return in_array(
            Abilities::CreateUsers,
            $this->getAbilities()
        );
    }

    /**
     * Check if the logged-in user can view users.
     */
    public function viewAny(User $user): bool
    {
        return in_array(
            Abilities::ViewUsers,
            $this->getAbilities()
        );
    }

    /**
     * Check if the logged-in user can view a user.
     */
    public function view(User $user, User $model): bool
    {
        return in_array(
            Abilities::ViewUsers,
            $this->getAbilities()
        );
    }

    /**
     * Check if the logged-in user can update users.
     */
    public function update(User $user, User $model): bool
    {
        return in_array(
            Abilities::UpdateUsers,
            $this->getAbilities()
        );
    }

    /**
     * Check if the logged-in user can delete users.
     */
    public function delete(User $user, User $model): bool
    {
        return in_array(
            Abilities::DeleteUsers,
            $this->getAbilities()
        );
    }
}
