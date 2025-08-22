<?php

namespace App\Services;

use App\Models\OtpCode;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OtpService
{
    public function generate(string $email, int $ttlMinutes = 10): string
    {
        $otp = (string)random_int(100000, 999999);
        OtpCode::updateOrCreate(
            ['email' => $email],
            [
                'code_hash' => Hash::make($otp),
                'expires_at' => now()->addMinutes($ttlMinutes),
                'attempts' => 0,
            ]
        );
        return $otp;
    }

    public function verify(string $email, string $code): bool
    {
        $row = OtpCode::where('email', $email)->first();
        if (!$row) return false;
        if ($row->expires_at <= now()) return false;
        if ($row->attempts >= 5) return false;

        $row->attempts += 1;
        $row->save();

        return password_verify($code, $row->code_hash);
    }
}
