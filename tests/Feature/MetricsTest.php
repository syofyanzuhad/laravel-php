<?php

namespace Tests\Feature;

use Tests\TestCase;

class MetricsTest extends TestCase
{
    public function test_metrics_and_benchmark_endpoints(): void
    {
        $this->get('/')
            ->assertStatus(200)
            ->assertHeader('X-Runtime-Name', 'laravel-php');

        $this->getJson('/metrics')->assertStatus(200);
        $this->getJson('/api/metrics')->assertStatus(200);
        $this->getJson('/api/benchmark?items=10&work=100')->assertStatus(200);
        $this->get('/benchmark')->assertStatus(200);
    }
}
