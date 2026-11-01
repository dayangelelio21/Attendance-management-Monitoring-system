<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UsersController extends APIController
{
    /**
     * GET /api/v1/users
     * Optionally include attendance records.
     */
    public function index(): AnonymousResourceCollection
    {
        $query = User::query();

        if ($this->include('attendances')) {
            $query->with('attendances');
        }

        return UserResource::collection(
            $query->paginate(10)
        );
    }

    /**
     * GET /api/v1/users/{user}
     * Optionally include attendance records.
     */
    public function show(User $user): UserResource
    {
        if ($this->include('attendances')) {
            $user->load('attendances');
        }

        return new UserResource($user);
    }
}
