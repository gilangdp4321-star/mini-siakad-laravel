<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginPageTest extends TestCase
{
    public function test_halaman_login()
    {
        $response = $this->get('/login');

        $response->assertStatus(200);
    }
}