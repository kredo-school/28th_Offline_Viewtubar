<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use App\Models\User;

class UserController extends Controller
{
    public function show(User $user)
    {
        $profile = CreatorProfile::where('user_id', $user->id)->first();
        $theme = $profile->design_theme ?? 'sky';

        if (! in_array($theme, ['sky', 'ocean', 'ice'], true)) {
            $theme = 'sky';
        }

        return view('users.show', [
            'user' => $user,
            'profile' => $profile,
            'theme' => $theme,
        ]);
    }
}