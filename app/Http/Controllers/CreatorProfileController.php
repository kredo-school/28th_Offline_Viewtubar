<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use Illuminate\Http\Request;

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
            'account_name'         => ['required', 'string', 'max:255'],
            'bio'                  => ['nullable', 'string'],
            'category_id'          => ['nullable', 'integer'],
            'featured_video_url'   => ['nullable', 'url', 'max:255'],
            'featured_video_url_2' => ['nullable', 'url', 'max:255'],
            'featured_video_url_3' => ['nullable', 'url', 'max:255'],
            'youtube_url'          => ['nullable', 'url', 'max:255'],
            'x_url'                => ['nullable', 'url', 'max:255'],
            'instagram_url'        => ['nullable', 'url', 'max:255'],
            'hero_image'           => ['nullable', 'image', 'max:4096'],
        ]);

        $user = $request->user();
        $profile = CreatorProfile::firstOrNew(['user_id' => $user->id]);

        // 新しい画像がアップロードされたときだけ保存パスを更新する
        if ($request->hasFile('hero_image')) {
            $validated['hero_image'] = $request->file('hero_image')->store('creator_profiles', 'public');
        } else {
            unset($validated['hero_image']);
        }

        $profile->fill($validated);
        $profile->user_id = $user->id;
        $profile->save();

        return redirect()
            ->route('creators.show', ['id' => $user->id])
            ->with('success', 'プロフィールを保存しました！');
   
    }
}