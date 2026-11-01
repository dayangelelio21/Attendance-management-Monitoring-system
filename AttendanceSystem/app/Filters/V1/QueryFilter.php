<?php

namespace App\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    protected Request $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    /**
     * Apply query parameters to the database query.
     */
    public function apply(Builder $builder): Builder
    {
        $this->builder = $builder;

        foreach ($this->request->query() as $key => $value) {

            // Ignore parameters without a matching filter method.
            if ($key === 'page' || !method_exists($this, $key)) {
                continue;
            }

            $this->$key($value);
        }

        return $this->builder;
    }
}
