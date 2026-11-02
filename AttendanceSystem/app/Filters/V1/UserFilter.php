<?php

namespace App\Filters\V1;

class UserFilter extends QueryFilter
{
    /**
     * Allowed columns for sorting.
     */
    protected array $sortable = [
        'name' => 'name',
        'email' => 'email',
        'created_at' => 'created_at',
        'updated_at' => 'updated_at',
    ];

    /**
     * Filter users by name.
     * Example: ?name=Ardee
     */
    public function name($value)
    {
        return $this->builder->where(
            'name',
            'LIKE',
            '%' . $value . '%'
        );
    }

    /**
     * Filter users by email.
     * Example: ?email=ardee@example.com
     */
    public function email($value)
    {
        return $this->builder->where('email', $value);
    }
}
