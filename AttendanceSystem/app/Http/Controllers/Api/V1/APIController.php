<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class APIController extends Controller
{
    use ApiResponses, AuthorizesRequests;

    /**
     * Check whether the authenticated user is allowed
     * to perform an action on a resource.
     */
    public function isAble(string $ability, mixed $arguments): bool
    {
        try {
            $this->authorize($ability, $arguments);

            return true;
        } catch (AuthorizationException $e) {
            return false;
        }
    }

    /**
     * Check whether the client requested a relationship
     * through the include query parameter.
     */
    public function include(string $relationship): bool
    {
        $include = request()->query('include');

        if (!$include) {
            return false;
        }

        $requestedIncludes = explode(',', $include);

        return in_array($relationship, $requestedIncludes);
    }
}
