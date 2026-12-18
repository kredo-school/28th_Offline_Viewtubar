<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function show(User $user)
    {
        $profile = CreatorProfile::where('user_id', $user->id)->first();
        $theme = $profile->design_theme ?? 'sky';

        if (! in_array($theme, ['sky', 'ocean', 'ice'], true)) {
            $theme = 'sky';
        }

        /** @var User|null $authUser */
        $authUser = Auth::user();

        $isMutualFollow = $authUser ? $authUser->isMutualFollow($user) : false;
        $canChat = $authUser ? $authUser->canChatWith($user) : false;

        return view('users.show', [
            'user' => $user,
            'profile' => $profile,
            'theme' => $theme,
            'isMutualFollow' => $isMutualFollow,
            'canChat' => $canChat,
        ]);
    }
}