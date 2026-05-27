<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessTest extends TestCase
{
    use RefreshDatabase;

    public function test_business_can_be_created()
    {
        $response = $this->postJson('/api/businesses', [
            'name' => 'Test Business'
        ]);

        $response->assertStatus(201);

        $this->assertDatabaseHas('businesses', [
            'name' => 'Test Business'
        ]);
    }
}