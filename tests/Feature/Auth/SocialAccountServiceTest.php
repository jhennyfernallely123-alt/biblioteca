<?php

use App\Exceptions\SocialAccountConflictException;
use App\Models\User;
use App\Services\SocialAccountService;

beforeEach(function () {
    $this->service = app(SocialAccountService::class);
});

it('finds an existing identity', function () {
    $user = User::factory()->create();
    $user->socialAccounts()->create([
        'provider' => 'google',
        'provider_id' => 'g-1',
    ]);

    expect($this->service->find('google', 'g-1')->user_id)->toBe($user->id);
});

it('links a new identity to a user', function () {
    $user = User::factory()->create();

    $this->service->link($user, 'google', 'g-1');

    expect($user->socialAccounts()->where('provider', 'google')->value('provider_id'))->toBe('g-1');
});

it('rejects an identity already linked to another user', function () {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $owner->socialAccounts()->create(['provider' => 'google', 'provider_id' => 'g-1']);

    expect(fn () => $this->service->link($other, 'google', 'g-1'))
        ->toThrow(SocialAccountConflictException::class);
});

it('rejects a second different identity for the same provider', function () {
    $user = User::factory()->create();
    $user->socialAccounts()->create(['provider' => 'google', 'provider_id' => 'g-1']);

    expect(fn () => $this->service->link($user, 'google', 'g-2'))
        ->toThrow(SocialAccountConflictException::class);
});

it('is idempotent for the same identity', function () {
    $user = User::factory()->create();

    $this->service->link($user, 'google', 'g-1');
    $this->service->link($user, 'google', 'g-1');

    expect($user->socialAccounts()->where('provider', 'google')->count())->toBe(1);
});
