<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_successful_registration_redirects_to_login_without_authenticating(): void
    {
        $response = $this->post('/register', [
            'name' => 'Test User',
            'nickname' => 'Tester',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertRedirect(route('login', absolute: false))
            ->assertSessionHas('status', __('ui.auth_registration_success'));

        $this->assertGuest();
    }

    public function test_nickname_is_required_to_register(): void
    {
        $this->post('/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ])->assertSessionHasErrors('nickname');

        $this->assertGuest();
    }
}
