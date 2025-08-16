<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HomePageTest extends TestCase
{
    public function test_home_page_shows_text()
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Laravel'); // This text must be visible on your homepage
    }
}
