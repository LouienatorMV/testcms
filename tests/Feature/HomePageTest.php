<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_renders_when_no_home_page_exists(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Join the');
    }
}
