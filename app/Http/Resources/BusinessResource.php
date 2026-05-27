<?php

use App\Domains\Business\Repositories\BusinessRepositoryInterface;
use App\Events\BusinessCreated;

class CreateBusinessAction
{
    public function __construct(
        private BusinessRepositoryInterface $repo
    ) {}

    public function execute(array $data)
    {
        $business = $this->repo->create($data);

        event(new BusinessCreated($business));

        return $business;
    }
}