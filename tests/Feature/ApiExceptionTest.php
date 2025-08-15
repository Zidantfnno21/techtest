<?php

namespace Tests\Feature;

use Tests\TestCase;

class ApiExceptionTest extends TestCase
{
    /** @test */
    public function unauthenticated_user_gets_json_error()
    {
        $response = $this->getJson('/api/products');

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'message' => 'Authentication required',
                'data' => null,
                'error' => 'You must be authenticated to access this resource'
            ]);
    }
}
