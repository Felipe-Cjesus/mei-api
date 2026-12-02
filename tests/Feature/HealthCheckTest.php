<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\DB;
use RuntimeException;
use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_endpoint_returns_ok_when_database_is_connected(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'message',
                'data' => [
                    'status',
                    'service',
                    'database',
                    'timestamp',
                ],
            ])
            ->assertJsonPath('data.status', 'ok')
            ->assertJsonPath('data.database', 'connected');
    }

    public function test_health_endpoint_returns_503_when_database_connection_fails(): void
    {
        DB::shouldReceive('connection->getPdo')
            ->once()
            ->andThrow(new RuntimeException('Connection refused'));

        $response = $this->getJson('/api/health');

        $response->assertStatus(503)
            ->assertJsonPath('message', 'Service unavailable.')
            ->assertJsonPath('data.status', 'error')
            ->assertJsonPath('data.database', 'disconnected');
    }
}

