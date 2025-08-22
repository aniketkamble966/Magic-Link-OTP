<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserToken;
use Illuminate\Support\Str;

class TokenService
{
    public function issue(User $user, int $ttlMinutes = 120): array
    {
        $plain = Str::random(60);
        UserToken::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plain),
            'expires_at' => now()->addMinutes($ttlMinutes),
        ]);
        return ['token' => $plain, 'expires_at' => now()->addMinutes($ttlMinutes)->toIso8601String()];
    }
}
