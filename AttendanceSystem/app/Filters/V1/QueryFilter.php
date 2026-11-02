<?php

namespace App\Filters\V1;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

abstract class QueryFilter
{
    protected Builder $builder;

    protected Request $request;

    /**
     * Allowed columns for sorting.
     * Child filter classes define their own sortable columns.
     */
    protected array $sortable = [];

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

    /**
     * Sort records using only approved columns.
     *
     * Example:
     * ?sort=status
     * ?sort=-created_at
     * ?sort=status,-attendance_date
     */
    public function sort($value): void
    {
        $sortAttributes = explode(',', $value);

        foreach ($sortAttributes as $attribute) {
            $direction = 'asc';

            if (str_starts_with($attribute, '-')) {
                $direction = 'desc';
                $attribute = substr($attribute, 1);
            }

            // Ignore columns that are not in the allowed list.
            if (!array_key_exists($attribute, $this->sortable)) {
                continue;
            }

            $column = $this->sortable[$attribute];

            $this->builder->orderBy($column, $direction);
        }
    }
}
