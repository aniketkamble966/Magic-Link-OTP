<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invitation;
use App\Models\User;
use App\Services\TokenService;

class MagicLinkController extends Controller
{
    public function getUserByToken(Request $request, TokenService $tokens)
    {
        $token = (string)$request->query('token', '');
        if (!$token) {
            return response()->json(['message' => 'Invalid token'], 422);
        }
        $inv = Invitation::where('token', hash('sha256', $token))
            ->where('token_expires_at', '>', now())
            ->first();

        if (!$inv) {
            // generic response (no leakage)
            return response()->json(['message' => 'Invalid or expired link'], 400);
        }

        // Create or find the user on link click
        $user = User::firstOrCreate(
            ['email' => strtolower($inv->email)],
            ['first_name' => $inv->first_name, 'last_name' => $inv->last_name]
        );

        $inv->accepted_at = now();
        $inv->save();

        // Issue a short-lived API token to continue the onboarding
        $issued = $tokens->issue($user);

        return response()->json([
            'user' => [
                'first_name' => $user->first_name,
                'last_name' => $user->last_name,
                'email' => $user->email,
            ],
            'auth' => $issued,
        ]);
    }
}
