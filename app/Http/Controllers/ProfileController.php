<?php

namespace App\Http\Controllers;

use App\Models\CreatorProfile;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ProfileController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $profile = CreatorProfile::where('user_id', $user->id)->first();

        // $followingCountNum = Schema::hasTable('follows')
        //     ? DB::table('follows')->where('follower_id', $user->id)->count()
        //     : 0;

        // $followersCountNum = Schema::hasTable('follows')
        //     ? DB::table('follows')->where('following_id', $user->id)->count()
        //     : 0;

        $followingCountNum = 0;
        $followersCountNum = 0;

        if (Schema::hasTable('follows')) {
            $user->loadCount([
                'followings', // $user->followings_count
                'followers',  // $user->followers_count
            ]);

            $followingCountNum = $user->followings_count;
            $followersCountNum = $user->followers_count;
        }

        // 最近チェックしたクリエイター（最新4件）
        $recentCreators = [];
        if (Schema::hasTable('profile_view_histories')) {
            $recentCreators = DB::table('profile_view_histories as h')
                ->join('users as u', 'u.id', '=', 'h.creator_user_id')
                ->leftJoin('creator_profiles as cp', 'cp.user_id', '=', 'u.id')
                ->where('h.user_id', $user->id)
                ->orderByDesc('h.viewed_at')
                ->limit(4)
                ->get([
                    'u.id',
                    'u.name',
                    'cp.account_name',
                    'cp.hero_image',
                    'h.viewed_at',
                ])
                ->map(function ($row) {
                    return [
                        'name' => $row->account_name ?: $row->name,
                        'badge' => 'クリエイター',
                        'badge_class' => 'bg-primary-subtle text-primary',
                        'avatar' => $row->hero_image ? asset('storage/' . $row->hero_image) : null,
                        'time' => Carbon::parse($row->viewed_at)->diffForHumans(),
                        'url' => url('/creators/' . $row->id),
                    ];
                })
                ->all();
        }

        // 来てくれた人：ログインユーザー履歴
        $loggedInVisitors = [];
        if (Schema::hasTable('profile_visits')) {
            $loggedInVisitors = DB::table('profile_visits as v')
                ->join('users as u', 'u.id', '=', 'v.visitor_user_id')
                ->leftJoin('creator_profiles as cp', 'cp.user_id', '=', 'u.id')
                ->where('v.profile_user_id', $user->id)
                ->whereNotNull('v.visitor_user_id')
                ->orderByDesc('v.visited_at')
                ->limit(10)
                ->get([
                    'u.name',
                    'cp.account_name',
                    'cp.hero_image',
                    'v.visitor_role',
                    'v.visited_at',
                ])
                ->map(function ($row) {
                    return [
                        'name' => $row->account_name ?: $row->name,
                        'role' => $row->visitor_role ?: '一般ユーザー',
                        'avatar' => $row->hero_image ? asset('storage/' . $row->hero_image) : null,
                        'time' => Carbon::parse($row->visited_at)->diffForHumans(),
                    ];
                })
                ->all();
        }

        // 来てくれた人：未ログインユーザー履歴
        $guestVisitors = [];
        if (Schema::hasTable('profile_visits')) {
            $guestVisitors = DB::table('profile_visits')
                ->where('profile_user_id', $user->id)
                ->whereNull('visitor_user_id')
                ->orderByDesc('visited_at')
                ->limit(10)
                ->get(['visitor_key', 'visited_at'])
                ->map(function ($row, $index) {
                    return [
                        'name' => 'ゲスト #' . ($index + 1),
                        'role' => '未ログイン',
                        'avatar' => null,
                        'time' => Carbon::parse($row->visited_at)->diffForHumans(),
                    ];
                })
                ->all();
        }

        return view('profile.index', [
            'user' => $user,
            'profile' => $profile,
            'followingCountNum' => $followingCountNum,
            'followersCountNum' => $followersCountNum,
            'recentCreators' => $recentCreators,
            'loggedInVisitors' => $loggedInVisitors,
            'guestVisitors' => $guestVisitors,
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
            ->map(fn($url) => is_string($url) ? trim($url) : null)
            ->filter(fn($url) => !empty($url))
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

        $users = $this->filterByType(
            $authUser->followers()
                ->leftJoin('creator_profiles as cp', 'cp.user_id', '=', 'users.id')
                ->select('users.*', 'cp.creator_type', 'cp.account_name', 'cp.avatar', 'cp.hero_image')
                ->orderBy('users.id', 'desc')
                ->get(),
            $type
        );

        [$followingIds, $followerIds] = $this->buildFollowIdLists($authUser);

        return view('profile.followers', [
            'users' => $users,
            'type' => $type,
            'followingIds' => $followingIds,
            'followerIds' => $followerIds,
        ]);
    }

    public function following(Request $request)
    {
        $type = $request->query('type', 'all'); // all | group | individual
        $authUser = $request->user();

        $users = $this->filterByType(
            $authUser->followings()
                ->leftJoin('creator_profiles as cp', 'cp.user_id', '=', 'users.id')
                ->select('users.*', 'cp.creator_type', 'cp.account_name', 'cp.avatar', 'cp.hero_image')
                ->orderBy('users.id', 'desc')
                ->get(),
            $type
        );

        [$followingIds, $followerIds] = $this->buildFollowIdLists($authUser);

        return view('profile.following', [
            'users' => $users,
            'type' => $type,
            'followingIds' => $followingIds,
            'followerIds' => $followerIds,
        ]);
    }

    private function buildFollowIdLists(User $authUser): array
    {
        if (!Schema::hasTable('follows')) {
            return [[], []];
        }

        // 自分がフォローしている相手ID / 自分をフォローしている相手ID
        $followingIds = $authUser->followings()->pluck('users.id')->all();
        $followerIds  = $authUser->followers()->pluck('users.id')->all();

        return [$followingIds, $followerIds];
    }

    private function filterByType($collection, string $type)
    {
        return $collection->filter(function ($user) use ($type) {
            $creatorType = $user->creator_type ?? $user->account_type ?? 'solo';

            return match ($type) {
                'group' => $creatorType === 'group',
                'individual' => $creatorType !== 'group', // 'solo' や null も個人扱い
                default => true, // 'all'
            };
        })->values();
    }
}
