<?php

namespace App\Domains\Business\Aggregates;

use App\Domains\Business\Models\Business;

class BusinessAggregateRepository
{
    public function create(array $data): Business
    {
        // Aggregate logic can be extended here later
        $business = Business::create($data);

        return $business;
    }
}