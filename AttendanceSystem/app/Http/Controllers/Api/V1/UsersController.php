<?php

namespace App\Http\Controllers\Api\V1;

use App\Filters\V1\UserFilter;
use App\Http\Requests\Api\V1\StoreUserRequest;
use App\Http\Requests\Api\V1\UpdateUserRequest;
use App\Http\Resources\V1\UserResource;
use App\Models\User;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Hash;

class UsersController extends APIController
{
    /**
     * GET /api/v1/users
     * Display filtered and sorted users.
     */
    public function index(
        UserFilter $filters
    ): AnonymousResourceCollection {
        if (!$this->isAble('viewAny', User::class)) {
            abort(403, 'You are not authorized to view users.');
        }

        $query = User::filter($filters);

        if ($this->include('attendances')) {
            $query->with('attendances');
        }

        return UserResource::collection(
            $query->paginate(10)
        );
    }

    /**
     * POST /api/v1/users
     * Create a new user.
     */
    public function store(StoreUserRequest $request)
    {
        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return new UserResource($user);
    }

    /**
     * GET /api/v1/users/{user}
     * Display one user.
     */
    public function show(User $user): UserResource
    {
        if (!$this->isAble('view', $user)) {
            abort(403, 'You are not authorized to view this user.');
        }

        if ($this->include('attendances')) {
            $user->load('attendances');
        }

        return new UserResource($user);
    }

    /**
     * PUT /api/v1/users/{user}
     * Replace a user's information.
     */
    public function replace(
        UpdateUserRequest $request,
        User $user
    ) {
        if (!$this->isAble('update', $user)) {
            return $this->notAuthorized(
                'You are not authorized to replace this user.'
            );
        }

        $attributes = $request->safe()->only([
            'name',
            'email',
            'password',
        ]);

        if (isset($attributes['password'])) {
            $attributes['password'] = Hash::make(
                $attributes['password']
            );
        }

        $user->update($attributes);

        return new UserResource($user);
    }

    /**
     * PATCH /api/v1/users/{user}
     * Partially update a user's information.
     */
    public function update(
        UpdateUserRequest $request,
        User $user
    ) {
        if (!$this->isAble('update', $user)) {
            return $this->notAuthorized(
                'You are not authorized to update this user.'
            );
        }

        $attributes = $request->safe()->only([
            'name',
            'email',
            'password',
        ]);

        if (isset($attributes['password'])) {
            $attributes['password'] = Hash::make(
                $attributes['password']
            );
        }

        $user->update($attributes);

        return new UserResource($user);
    }

    /**
     * DELETE /api/v1/users/{user}
     * Delete a user.
     */
    public function destroy(User $user)
    {
        if (!$this->isAble('delete', $user)) {
            return $this->notAuthorized(
                'You are not authorized to delete this user.'
            );
        }

        $user->delete();

        return $this->ok('User successfully deleted.');
    }
}
