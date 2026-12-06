<?php

namespace App\Services;

use App\Exceptions\SocialAccountConflictException;
use App\Models\SocialAccount;
use App\Models\User;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;

class SocialAccountService
{
    public function find(string $provider, string $providerId): ?SocialAccount
    {
        return SocialAccount::query()
            ->where('provider', $provider)
            ->where('provider_id', $providerId)
            ->first();
    }

    public function link(User $user, string $provider, string $providerId): SocialAccount
    {
        try {
            return DB::transaction(function () use ($user, $provider, $providerId) {
                $identity = $this->find($provider, $providerId);

                if ($identity && $identity->user_id !== $user->getKey()) {
                    throw new SocialAccountConflictException;
                }

                $current = $user->socialAccounts()->where('provider', $provider)->first();

                if ($current && $current->provider_id !== $providerId) {
                    throw new SocialAccountConflictException;
                }

                return $current ?? $user->socialAccounts()->create([
                    'provider' => $provider,
                    'provider_id' => $providerId,
                ]);
            });
        } catch (UniqueConstraintViolationException) {
            throw new SocialAccountConflictException;
        }
    }
}
