<?php

namespace App\Actions;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class SaveUserProfileAction
{
    public function execute(User $user, array $data): User
    {
        validator($data, [
            'password' => ['required', Password::defaults()],
            'dob' => ['required','date'],
            'contact_number' => ['required','string','max:20'],
            'confirmation_flag' => ['required','boolean'],
        ])->validate();

        $user->password = Hash::make($data['password']);
        $user->dob = $data['dob'];
        $user->contact_number = $data['contact_number'];
        $user->confirmation_flag = (bool)$data['confirmation_flag'];
        $user->save();

        return $user;
    }
}
