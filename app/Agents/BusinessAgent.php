<?php
namespace App\Agents;

use App\Domains\Business\Actions\CreateBusinessAction;

class BusinessAgent
{
    public function create(array $data)
    {
        return app(CreateBusinessAction::class)->execute($data);
    }
}