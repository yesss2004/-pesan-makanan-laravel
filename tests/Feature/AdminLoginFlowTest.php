<?php

namespace Tests\Feature;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class AdminLoginFlowTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_redirects_to_dashboard_from_both_logins(): void
    {
        $this->artisan('migrate');
        $this->seed();
        $r1 = $this->post('/login', ['email' => 'admin@example.com', 'password' => 'password']);
        $r1->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk();
        $this->post('/logout');

        $r2 = $this->post('/admin/login', ['email' => 'admin@example.com', 'password' => 'password']);
        $r2->assertRedirect('/admin/dashboard');
        $this->get('/admin/dashboard')->assertOk();
    }
}
