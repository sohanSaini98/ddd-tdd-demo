<?php

namespace App\Events;

use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class BusinessCreated
{
    use Dispatchable, SerializesModels;

    public $business;

    public function __construct($business)
    {
        $this->business = $business;
    }
}