<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_guest_is_redirected_to_student_login_from_catalog(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }
}
