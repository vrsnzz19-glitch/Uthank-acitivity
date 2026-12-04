<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_homepage_redirects_to_the_loans_page(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('loans.index'));
    }
}
