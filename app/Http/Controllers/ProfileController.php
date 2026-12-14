<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        return view('profile.index', [
            'user' => $user,
        ]);
    }

    public function followers(Request $request)
    {
        $type = $request->query('type', 'all'); // all | group | individual
        $authUser = $request->user();

        // フォロワー取得（実際のフォローテーブル・リレーションがある場合はそちらに差し替え）
        $users = $this->filterByType(
            User::where('id', '!=', $authUser->id)->get(),
            $type
        );

        return view('profile.followers', [
            'users' => $users,
            'type' => $type,
        ]);
    }

    public function following(Request $request)
    {
        $type = $request->query('type', 'all'); // all | group | individual
        $authUser = $request->user();

        // フォロー中取得（実際のフォローテーブル・リレーションがある場合はそちらに差し替え）
        $users = $this->filterByType(
            User::where('id', '!=', $authUser->id)->get(),
            $type
        );

        return view('profile.following', [
            'users' => $users,
            'type' => $type,
        ]);
    }

    private function filterByType($collection, string $type)
    {
        return $collection->filter(function ($user) use ($type) {
            return match ($type) {
                'group' => ($user->account_type ?? null) === 'group',
                'individual' => ($user->account_type ?? 'individual') !== 'group',
                default => true, // 'all'
            };
        })->values();
    }
}

// namespace App\Http\Controllers;

// use App\Models\CreatorProfile;
// use Illuminate\Http\Request;

// class ProfileController extends Controller
// {
//     public function index(Request $request)
//     {
//         $user = $request->user();
//         $profile = CreatorProfile::where('user_id', $user->id)->first();

//         return view('profile.index', compact('user', 'profile'));
//     }
// }