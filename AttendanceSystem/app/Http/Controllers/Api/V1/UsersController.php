<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class UsersController extends Controller
{
    /**
     * GET /api/v1/users
     * Display all users.
     */
    public function index(): AnonymousResourceCollection
    {
        return UserResource::collection(
            User::with('attendances')->paginate(10)
        );
    }

    /**
     * GET /api/v1/users/{user}
     * Display one user.
     */
    public function show(User $user): UserResource
    {
        return new UserResource(
            $user->load('attendances')
        );
    }
}
