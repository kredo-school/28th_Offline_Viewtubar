<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CreatorProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user();
        $profile = CreatorProfile::where('user_id', $user->id)->first();

        return view('profile.edit', compact('user', 'profile'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'design_theme'         => ['nullable', Rule::in(['sky', 'ocean', 'brown'])],
            'account_name'         => ['required', 'string', 'max:255'],
            'creator_type'         => [
                'required',
                Rule::in([CreatorProfile::TYPE_SOLO, CreatorProfile::TYPE_GROUP]),
            ],
            'bio'                  => ['nullable', 'string'],
            'category_id'          => ['nullable', 'integer'],
            'featured_video_url'   => ['nullable', 'url', 'max:255'],
            'featured_video_url_2' => ['nullable', 'url', 'max:255'],
            'featured_video_url_3' => ['nullable', 'url', 'max:255'],
            'youtube_url'          => ['nullable', 'url', 'max:255'],
            'x_url'                => ['nullable', 'url', 'max:255'],
            'instagram_url'        => ['nullable', 'url', 'max:255'],
            'avatar'               => ['nullable', 'image', 'max:4096'],
            'hero_image'           => ['nullable', 'image', 'max:4096'],
        ]);

        $user = $request->user();
        $profile = CreatorProfile::firstOrNew(['user_id' => $user->id]);

        // 新しい画像がアップロードされたときだけ保存パスを更新する
        if ($request->hasFile('avatar')) {
            $validated['avatar'] = $request->file('avatar')->store('creator_profiles', 'public');
        } else {
            unset($validated['avatar']);
        }

        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('creator_profiles', 'public');
        } else {
            unset($validated['hero_image']);
        }

        // 新規作成時に未指定ならデフォルトで 'solo' にする
        if (! $profile->exists && empty($validated['creator_type'])) {
            $validated['creator_type'] = CreatorProfile::TYPE_SOLO;
        }

        $profile->fill($validated);
        $profile->user_id = $user->id;
        $profile->save();

        return redirect()
            ->route('creators.show', ['creator' => $profile->id]) // または ['creator' => $profile]
            ->with('success', 'プロフィールを保存しました！');
        }
}