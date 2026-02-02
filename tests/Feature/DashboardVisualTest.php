<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardVisualTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads()
    {
        $this->get('/dashboard')->assertStatus(302); // auth redirect expected
    }
}
