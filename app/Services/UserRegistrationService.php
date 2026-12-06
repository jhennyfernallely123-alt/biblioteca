<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\DB;

class UserRegistrationService
{
    public function __construct(private DefaultShelvesService $defaultShelves) {}

    public function register(array $attributes): User
    {
        $user = DB::transaction(function () use ($attributes) {
            $user = User::create($attributes);

            $this->defaultShelves->createFor($user);

            return $user;
        });

        event(new Registered($user));

        return $user;
    }
}
