<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\User;
use App\Services\OtpService;
use App\Services\TokenService;
use App\Notifications\OtpNotification;

class EmailOtpController extends Controller
{
    public function verifyEmail(Request $request)
    {
        $data = $request->validate(['email' => ['required','email:rfc,dns']]);
        $exists = Invitation::where('email', strtolower($data['email']))->exists();
        if (!$exists) {
            return response()->json(['message' => 'Invitation required'], 403);
        }
        $inv = Invitation::where('email', strtolower($data['email']))->latest()->first();
        return response()->json([
            'user' => [
                'first_name' => $inv->first_name,
                'last_name' => $inv->last_name,
                'email' => $inv->email,
            ]
        ]);
    }

    public function sendOtp(Request $request, OtpService $otp)
    {
        $data = $request->validate(['email' => ['required','email:rfc,dns']]);
        $exists = Invitation::where('email', strtolower($data['email']))->exists();
        if (!$exists) {
            return response()->json(['message' => 'Invitation required'], 403);
        }
        $code = $otp->generate(strtolower($data['email']));

        // Notify
        $notifiable = new class {
            use \Illuminate\Notifications\Notifiable;
            public function routeNotificationForMail() { return $this->email; }
            public string $email;
        };
        $notifiable->email = $data['email'];
        $notifiable->notify(new OtpNotification($code));

        return response()->json(['message' => 'OTP sent if email exists'], 200);
    }

    public function verifyOtp(Request $request, OtpService $otp, TokenService $tokens)
    {
        $data = $request->validate([
            'email' => ['required','email:rfc,dns'],
            'code' => ['required','digits:6'],
        ]);

        if (!$otp->verify(strtolower($data['email']), $data['code'])) {
            return response()->json(['message' => 'Invalid code'], 422);
        }

        // Create or find the user now that OTP is verified
        $inv = Invitation::where('email', strtolower($data['email']))->latest()->first();
        $user = User::firstOrCreate(
            ['email' => strtolower($inv->email)],
            ['first_name' => $inv->first_name, 'last_name' => $inv->last_name]
        );

        $issued = $tokens->issue($user);
        return response()->json(['auth' => $issued], 200);
    }
}
