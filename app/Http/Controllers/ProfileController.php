<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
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

    public function edit(Request $request)
    {
        $user = $request->user();

        // ログインユーザーのプロフィールを取得（なければ新規インスタンス）
        $profile = CreatorProfile::firstOrNew([
            'user_id' => $user->id,
        ]);

        return view('profile.edit', [
            'user' => $user,
            'profile' => $profile,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'creator_type' => ['required', 'in:solo,group'],
            'account_name' => ['required', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer'],
            'bio' => ['nullable', 'string'],
            'featured_video_urls' => ['nullable', 'array', 'max:3'],
            'featured_video_urls.*' => ['nullable', 'url', 'max:255'],
        ]);

        // 空白や未入力を除去し、最大3件の配列に整形
        $videoUrls = collect($validated['featured_video_urls'] ?? [])
            ->map(fn ($url) => is_string($url) ? trim($url) : null)
            ->filter(fn ($url) => !empty($url))
            ->take(3)
            ->values()
            ->all();

        $user = $request->user();

        CreatorProfile::updateOrCreate(
            ['user_id' => $user->id],
            [
                'creator_type' => $validated['creator_type'],
                'account_name' => $validated['account_name'],
                'category_id' => $validated['category_id'] ?? null,
                'bio' => $validated['bio'] ?? null,
                'featured_video_urls' => $videoUrls,
            ]
        );

        return redirect()
            ->route('profile.edit')
            ->with('status', 'プロフィールを保存しました。');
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