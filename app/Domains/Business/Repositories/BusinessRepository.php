<?php

namespace App\Domains\Business\Repositories;

use App\Domains\Business\Models\Business;

class BusinessRepository implements BusinessRepositoryInterface
{
    public function create(array $data)
    {
        return Business::create($data);
    }
}