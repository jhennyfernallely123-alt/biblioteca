<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\SocialAccountConflictException;
use App\Http\Controllers\Controller;
use App\Mail\SocialAccountLinkMail;
use App\Models\User;
use App\Services\SocialAccountService;
use App\Services\UserRegistrationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Str;
use Laravel\Socialite\AbstractUser;
use Laravel\Socialite\Facades\Socialite;
use Symfony\Component\HttpFoundation\RedirectResponse as SymfonyRedirectResponse;

class SocialAuthController extends Controller
{
    private const PROVIDERS = ['google'];

    private const LINK_TTL_MINUTES = 60;

    public function __construct(
        private UserRegistrationService $registrations,
        private SocialAccountService $socialAccounts,
    ) {}

    public function redirect(string $provider): SymfonyRedirectResponse
    {
        $this->ensureConfigured($provider);

        return Socialite::driver($provider)->redirect();
    }

    public function callback(Request $request, string $provider): RedirectResponse
    {
        $this->ensureConfigured($provider);

        try {
            $socialUser = Socialite::driver($provider)->user();
        } catch (\Throwable $exception) {
            report($exception);

            return $this->loginError(__('auth.social_failed'));
        }

        $email = $socialUser->getEmail();

        if (! $email) {
            return $this->loginError(__('auth.social_email_missing'));
        }

        if (! $this->emailIsVerified($provider, $socialUser)) {
            return $this->loginError(__('auth.social_email_unverified', ['provider' => ucfirst($provider)]));
        }

        $providerId = (string) $socialUser->getId();

        if ($providerId === '') {
            return $this->loginError(__('auth.social_failed'));
        }

        $identity = $this->socialAccounts->find($provider, $providerId);

        if ($identity) {
            return $this->login($request, $identity->user);
        }

        $email = Str::lower($email);
        $existing = User::where('email', $email)->first();

        if ($existing) {
            $sent = $this->sendLink($existing, $provider, $providerId);

            return redirect()->route('login')->with(
                $sent ? 'status' : 'error',
                $sent ? __('auth.social_link_sent') : __('auth.social_link_failed'),
            );
        }

        $user = $this->registrations->register([
            'name' => $socialUser->getName() ?: Str::before($email, '@'),
            'nickname' => null,
            'email' => $email,
            'password' => Str::random(40),
        ]);

        $user->forceFill(['email_verified_at' => now()])->save();
        $this->socialAccounts->link($user, $provider, $providerId);

        return $this->login($request, $user);
    }

    public function link(Request $request, string $provider, string $user): RedirectResponse
    {
        $this->ensureConfigured($provider);

        $user = User::findOrFail($user);

        $providerId = (string) $request->query('provider_id', '');

        if ($providerId === '') {
            return $this->loginError(__('auth.social_link_invalid'));
        }

        if (Auth::check() && (int) Auth::id() !== (int) $user->getKey()) {
            return $this->loginError(__('auth.social_link_invalid'));
        }

        try {
            $this->socialAccounts->link($user, $provider, $providerId);
        } catch (SocialAccountConflictException) {
            return $this->loginError(__('auth.social_link_conflict'));
        }

        if ($user->email_verified_at === null) {
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        return $this->login($request, $user, __('auth.social_linked', ['provider' => ucfirst($provider)]));
    }

    private function login(Request $request, User $user, ?string $status = null): RedirectResponse
    {
        Auth::login($user);
        $request->session()->regenerate();

        $redirect = $user->nickname === null
            ? redirect()->route('profile.complete')
            : redirect()->intended(route('dashboard', absolute: false));

        return $status ? $redirect->with('success', $status) : $redirect;
    }

    private function loginError(string $message): RedirectResponse
    {
        return redirect()->route('login')->with('error', $message);
    }

    private function sendLink(User $user, string $provider, string $providerId): bool
    {
        $url = URL::temporarySignedRoute(
            'auth.social.link',
            now()->addMinutes(self::LINK_TTL_MINUTES),
            ['provider' => $provider, 'user' => $user->getKey(), 'provider_id' => $providerId],
        );

        try {
            Mail::to($user->email)
                ->locale($user->locale ?: config('app.locale'))
                ->send(new SocialAccountLinkMail($user, $url, $provider));

            return true;
        } catch (\Throwable $exception) {
            report($exception);

            return false;
        }
    }

    private function emailIsVerified(string $provider, AbstractUser $socialUser): bool
    {
        if ($provider !== 'google') {
            return true;
        }

        $raw = $socialUser->getRaw() ?? [];
        $verified = $raw['email_verified'] ?? $raw['verified_email'] ?? false;

        return filter_var($verified, FILTER_VALIDATE_BOOLEAN);
    }

    private function ensureConfigured(string $provider): void
    {
        abort_unless(in_array($provider, self::PROVIDERS, true), 404);

        abort_unless(
            filled(config("services.{$provider}.client_id"))
            && filled(config("services.{$provider}.client_secret")),
            404,
        );
    }
}
