<?php

namespace Tests\Feature\Auth;

use App\Mail\SocialAccountLinkMail;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Laravel\Socialite\Contracts\Provider;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use RuntimeException;
use Tests\TestCase;

class SocialAuthTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.google' => ['client_id' => 'google-id', 'client_secret' => 'google-secret'],
        ]);
    }

    public function test_google_routes_are_literal_and_named(): void
    {
        $this->assertSame('/auth/google/redirect', route('auth.google.redirect', absolute: false));
        $this->assertSame('/auth/google/callback', route('auth.google.callback', absolute: false));
        $this->assertSame('/auth/google/link/1', route('auth.social.link', ['provider' => 'google', 'user' => 1], absolute: false));
    }

    public function test_facebook_access_is_not_available(): void
    {
        $this->get('/auth/facebook/redirect')->assertNotFound();
        $this->get('/auth/facebook/callback')->assertNotFound();
    }

    public function test_new_social_user_is_created_and_sent_to_complete_nickname(): void
    {
        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Ana Social',
            'email' => 'ana@example.com',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('profile.complete'));
        $this->assertAuthenticated();

        $user = User::where('email', 'ana@example.com')->firstOrFail();

        $this->assertNull($user->nickname);
        $this->assertFalse($user->is_master);
        $this->assertNotNull($user->email_verified_at);
        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $user->id,
            'provider' => 'google',
            'provider_id' => 'google-123',
        ]);
        $this->assertDatabaseCount('shelves', 4);
    }

    public function test_existing_email_is_not_linked_and_receives_a_signed_link(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'name' => 'Ana',
            'email' => 'ana@example.com',
            'nickname' => 'Ana',
        ]);

        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Otro Nombre',
            'email' => 'ana@example.com',
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status');
        $this->assertGuest();
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('social_accounts', 0);
        $this->assertSame('Ana', $user->fresh()->name);

        Mail::assertSent(
            SocialAccountLinkMail::class,
            fn (SocialAccountLinkMail $mail) => $mail->hasTo($user->email)
                && str_contains($mail->url, 'signature'),
        );
    }

    public function test_existing_social_account_logs_in_without_creating_another_user(): void
    {
        $user = User::factory()->create(['nickname' => 'Ana']);
        $user->socialAccounts()->create([
            'provider' => 'google',
            'provider_id' => 'google-123',
        ]);

        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Ana Social',
            'email' => $user->email,
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseCount('users', 1);
        $this->assertDatabaseCount('social_accounts', 1);
    }

    public function test_unverified_google_email_is_rejected(): void
    {
        Mail::fake();

        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Ana Social',
            'email' => 'ana@example.com',
            'email_verified' => false,
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', __('auth.social_email_unverified', ['provider' => 'Google']));
        $this->assertGuest();
        $this->assertDatabaseCount('users', 0);
        Mail::assertNothingSent();
    }

    public function test_provider_without_email_returns_to_login_with_an_error(): void
    {
        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Ana Social',
            'email' => null,
        ]);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'El proveedor no nos dio un correo. Usa otro método de acceso.');
        $this->assertGuest();
    }

    public function test_unconfigured_provider_returns_not_found(): void
    {
        config([
            'services.google' => ['client_id' => null, 'client_secret' => null],
        ]);

        $this->get('/auth/google/redirect')->assertNotFound();
    }

    public function test_provider_cancellation_returns_to_login_with_an_error(): void
    {
        $driver = Mockery::mock(Provider::class);
        $driver->shouldReceive('user')->once()->andThrow(new RuntimeException('denied'));

        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($driver);

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', 'No pudimos completar el acceso con el proveedor. Inténtalo de nuevo.');
        $this->assertGuest();
    }

    public function test_redirect_route_returns_the_provider_redirect(): void
    {
        $driver = Mockery::mock(Provider::class);
        $driver->shouldReceive('redirect')->once()->andReturn(redirect('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')->once()->with('google')->andReturn($driver);

        $this->get('/auth/google/redirect')
            ->assertRedirect('https://accounts.google.com/o/oauth2/auth');
    }

    public function test_signed_link_links_an_existing_account_and_logs_in(): void
    {
        $user = User::factory()->create([
            'nickname' => 'Ana',
            'email_verified_at' => null,
        ]);

        $url = URL::temporarySignedRoute(
            'auth.social.link',
            now()->addMinutes(10),
            ['provider' => 'google', 'user' => $user->id, 'provider_id' => 'google-123'],
        );

        $response = $this->get($url);

        $response->assertRedirect(route('dashboard'));
        $response->assertSessionHas('success');
        $this->assertAuthenticatedAs($user);
        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $user->id,
            'provider' => 'google',
            'provider_id' => 'google-123',
        ]);
        $this->assertNotNull($user->fresh()->email_verified_at);
    }

    public function test_signed_link_rejects_tampered_or_expired_urls(): void
    {
        $user = User::factory()->create();

        $this->get("/auth/google/link/{$user->id}?provider_id=google-123")
            ->assertForbidden();

        $expired = URL::temporarySignedRoute(
            'auth.social.link',
            now()->subMinute(),
            ['provider' => 'google', 'user' => $user->id, 'provider_id' => 'google-123'],
        );

        $this->get($expired)->assertForbidden();

        $this->assertDatabaseCount('social_accounts', 0);
    }

    public function test_signed_link_rejects_an_identity_owned_by_another_account(): void
    {
        $owner = User::factory()->create();
        $owner->socialAccounts()->create([
            'provider' => 'google',
            'provider_id' => 'google-123',
        ]);

        $user = User::factory()->create();

        $url = URL::temporarySignedRoute(
            'auth.social.link',
            now()->addMinutes(10),
            ['provider' => 'google', 'user' => $user->id, 'provider_id' => 'google-123'],
        );

        $response = $this->get($url);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', __('auth.social_link_conflict'));
        $this->assertDatabaseMissing('social_accounts', ['user_id' => $user->id]);
    }

    public function test_signed_link_rejects_a_different_authenticated_user(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $url = URL::temporarySignedRoute(
            'auth.social.link',
            now()->addMinutes(10),
            ['provider' => 'google', 'user' => $user->id, 'provider_id' => 'google-123'],
        );

        $response = $this->actingAs($other)->get($url);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', __('auth.social_link_invalid'));
        $this->assertDatabaseMissing('social_accounts', ['user_id' => $user->id]);
    }

    public function test_signed_link_allows_a_master_account_after_email_verification(): void
    {
        $master = User::factory()->master()->create(['nickname' => 'master']);

        $url = URL::temporarySignedRoute(
            'auth.social.link',
            now()->addMinutes(10),
            ['provider' => 'google', 'user' => $master->id, 'provider_id' => 'google-master'],
        );

        $this->get($url)->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('social_accounts', [
            'user_id' => $master->id,
            'provider' => 'google',
            'provider_id' => 'google-master',
        ]);
        $this->assertTrue($master->fresh()->is_master);
    }

    public function test_social_link_messages_are_available_in_english(): void
    {
        app()->setLocale('en');

        $this->assertSame(
            'Confirm linking Google to Biblioteca',
            __('auth.social_link_subject', ['provider' => 'Google', 'app' => 'Biblioteca']),
        );
    }

    public function test_social_link_mail_renders_the_signed_url(): void
    {
        $user = User::factory()->create(['name' => 'Ana']);

        $html = (new SocialAccountLinkMail($user, 'https://example.com/auth/google/link/1?signature=abc', 'google'))->render();

        $this->assertStringContainsString('https://example.com/auth/google/link/1?signature=abc', $html);
        $this->assertStringContainsString('Ana', $html);
    }

    public function test_mail_failure_returns_an_error_without_linking(): void
    {
        $user = User::factory()->create(['email' => 'ana@example.com']);

        $this->mockProvider('google', [
            'id' => 'google-123',
            'name' => 'Ana Social',
            'email' => 'ana@example.com',
        ]);

        Mail::shouldReceive('to')->once()->andThrow(new RuntimeException('smtp down'));

        $response = $this->get('/auth/google/callback');

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('error', __('auth.social_link_failed'));
        $this->assertGuest();
        $this->assertDatabaseCount('social_accounts', 0);
    }

    private function mockProvider(string $provider, array $data): void
    {
        $raw = array_merge(['email_verified' => true], $data);

        $socialiteUser = (new SocialiteUser)->setRaw($raw)->map($data);

        $driver = Mockery::mock(Provider::class);
        $driver->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')->once()->with($provider)->andReturn($driver);
    }
}
