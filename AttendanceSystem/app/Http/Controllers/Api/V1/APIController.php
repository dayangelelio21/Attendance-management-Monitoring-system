<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Traits\ApiResponses;

class APIController extends Controller
{
    use ApiResponses;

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
