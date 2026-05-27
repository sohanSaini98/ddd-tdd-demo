<?php

namespace App\Domains\Business\Actions;

use App\Domains\Business\Services\BusinessService;

class CreateBusinessAction
{
    public function __construct(
        private BusinessService $service
    ) {}

    public function execute(array $data)
    {
        return $this->service->create($data);
    }
}