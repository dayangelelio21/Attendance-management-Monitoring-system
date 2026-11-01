<?php

namespace App\Http\Controllers;

use App\Traits\ApiResponses;

class ApiTestController extends Controller
{
    use ApiResponses;

    public function ping()
    {
        return $this->ok('API is working');
    }
}
