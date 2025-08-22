<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Actions\SaveUserProfileAction;

class ProfileController extends Controller
{
    public function saveProfile(Request $request, SaveUserProfileAction $action)
    {
        $user = $request->user();
        $action->execute($user, $request->all());
        return response()->json(['message' => 'Profile saved'], 200);
    }
}
