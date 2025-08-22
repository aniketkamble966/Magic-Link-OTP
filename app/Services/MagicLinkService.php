<?php

namespace App\Services;

use App\Models\MagicLink;
use App\Models\User;
use Illuminate\Support\Str;

class MagicLinkService
{
    public function create(User $user, int $ttlMinutes = 30): MagicLink
    {
        $plain = Str::random(40);
        $link = MagicLink::create([
            'user_id' => $user->id,
            'token' => hash('sha256', $plain),
            'expires_at' => now()->addMinutes($ttlMinutes),
        ]);
        // attach plain for emailing
        $link->plain_token = $plain;
        return $link;
    }

    public function consume(string $plain): ?User
    {
        $hashed = hash('sha256', $plain);
        $record = MagicLink::where('token', $hashed)
            ->whereNull('used_at')
            ->where('expires_at', '>', now())
            ->first();

        if (!$record) return null;

        $record->used_at = now();
        $record->save();

        return $record->user;
    }
}
