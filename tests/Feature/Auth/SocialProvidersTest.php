<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class SocialProvidersTest extends TestCase
{
    use RefreshDatabase;

    public function test_google_is_disabled_without_credentials(): void
    {
        config([
            'services.google' => ['client_id' => null, 'client_secret' => null],
        ]);

        $this->get('/login')->assertInertia(fn (Assert $page) => $page
            ->where('socialProviders.google', false)
            ->missing('socialProviders.facebook'));
    }

    public function test_google_is_enabled_with_credentials(): void
    {
        config([
            'services.google' => ['client_id' => 'google-id', 'client_secret' => 'google-secret'],
        ]);

        $this->get('/login')->assertInertia(fn (Assert $page) => $page
            ->where('socialProviders.google', true)
            ->missing('socialProviders.facebook'));
    }
}
