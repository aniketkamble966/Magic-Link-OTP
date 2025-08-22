<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Invitation;
use App\Models\User;
use App\Services\MagicLinkService;
use App\Notifications\MagicInviteNotification;

class InvitationController extends Controller
{
    public function invite(Request $request, MagicLinkService $magic)
    {
        $data = $request->validate([
            'email' => ['required','email:rfc,dns'],
            'first_name' => ['required','string','max:100'],
            'last_name' => ['required','string','max:100'],
        ]);

        $tokenPlain = Str::random(48);
        $inv = Invitation::create([
            'email' => strtolower($data['email']),
            'first_name' => $data['first_name'],
            'last_name' => $data['last_name'],
            'token' => hash('sha256', $tokenPlain),
            'token_expires_at' => now()->addMinutes(30),
            'created_by' => $request->user()?->id,
        ]);

        // We create a *pending* user only after the link is clicked (per brief).
        // Build magic link URL – your frontend or Postman will open it and call GET /api/magic-link/user
        $link = url('/api/magic-link/user?token=' . $tokenPlain);

        // Send email that matches the Figma copy as closely as possible
        // We'll notify a "notifiable" stub with mail to the invited email
        $notifiable = new class {
            use \Illuminate\Notifications\Notifiable;
            public function routeNotificationForMail() { return $this->email; }
            public string $email;
        };
        $notifiable->email = $data['email'];
        $notifiable->notify(new MagicInviteNotification($data['first_name'], $link));

        return response()->json(['message' => 'If the email is valid, an invitation will arrive shortly.'], 200);
    }
}
