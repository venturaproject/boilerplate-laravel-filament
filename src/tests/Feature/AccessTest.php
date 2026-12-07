<?php

declare(strict_types=1);

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AccessTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        config([
            'logging.default' => 'array',
            'logging.channels.array' => [
                'driver' => 'array',
            ],
        ]);

        $response = $this->get('/admin/login');

        $response->assertStatus(200);
    }
}
