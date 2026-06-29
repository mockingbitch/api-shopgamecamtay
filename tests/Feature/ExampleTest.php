<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_home_redirects_guest_to_login_via_dashboard(): void
    {
        $this->get('/')
            ->assertRedirect(route('dashboard'))
            ->assertRedirect('/admin');

        $this->get('/admin')->assertRedirect('/login');
    }
}
