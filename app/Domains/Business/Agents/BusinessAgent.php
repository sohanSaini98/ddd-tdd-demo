<?php

namespace App\Domains\Business\Agents;

use App\Domains\Business\Actions\CreateBusinessAction;

class BusinessAgent
{
    public function __construct(
        private CreateBusinessAction $createAction
    ) {}

    public function createBusiness(array $data)
    {
        return $this->createAction->execute($data);
    }
}