<?php

namespace App\Domains\Business\Aggregates;

use App\Domains\Business\Models\Business;

class BusinessAggregate
{
    public function __construct(
        public Business $business
    ) {}

    public static function create(array $data): self
    {
        $business = Business::create($data);

        return new self($business);
    }

    public function entity(): Business
    {
        return $this->business;
    }
}