<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\UserFilter;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UsersController extends APIController
{
    /**
     * GET /api/v1/users
     * Display filtered and sorted users.
     */
    public function index(UserFilter $filters): AnonymousResourceCollection
    {
        $query = User::filter($filters);

        if ($this->include('attendances')) {
            $query->with('attendances');
        }

        return UserResource::collection(
            $query->paginate(10)
        );
    }

    /**
     * GET /api/v1/users/{user}
     * Display one user.
     */
    public function show(User $user): UserResource
    {
        if ($this->include('attendances')) {
            $user->load('attendances');
        }

        return new UserResource($user);
    }
}
