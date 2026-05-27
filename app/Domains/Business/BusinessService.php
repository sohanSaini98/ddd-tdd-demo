<?php

namespace App\Domains\Business\Services;

use App\Domains\Business\Aggregates\BusinessAggregate;
use App\Domains\Business\Repositories\BusinessRepositoryInterface;
use App\Events\BusinessCreated;

class BusinessService
{
    public function __construct(
        private BusinessRepositoryInterface $repo
    ) {}

    public function create(array $data)
    {
        // Aggregate layer
        $aggregate = BusinessAggregate::create($data);

        // Save via repo
        $business = $this->repo->create($aggregate->entity()->toArray());

        // Event trigger
        event(new BusinessCreated($business));

        return $business;
    }
}