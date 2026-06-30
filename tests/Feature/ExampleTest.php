<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_military_pages_respond(): void
    {
        $this->get(route('military.personal'))->assertOk();
        $this->get(route('military.module', ['slug' => 'ascensos']))->assertOk();
        $this->get('/militar/modulo/no-existe')->assertNotFound();
    }
}
