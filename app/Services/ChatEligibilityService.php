<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Collection;

class ChatEligibilityService
{
    /**
     * ログインユーザーがチャット可能な相手ユーザー一覧を取得
     * - Admin (role = 1) は自分以外の全ユーザー
     * - YouTuber (role = 2) は Admin (role = 1) と相互フォローのユーザー
     */
    public function getAllowedChatUsers(User $currentUser): Collection
    {
        if ($currentUser->isAdmin()) {
            return User::query()
                ->where('id', '!=', $currentUser->id)
                ->orderBy('name')
                ->get();
        }

        // 自分がフォローしているID一覧（follows テーブル経由）
        $followingIds = $currentUser->followings()->pluck('users.id');

        // 自分をフォローしているID一覧（follows テーブル経由）
        $followerIds = $currentUser->followers()->pluck('users.id');

        // 相互フォローのID一覧
        $mutualFollowIds = $followingIds->intersect($followerIds)->values();

        return User::query()
            ->where('id', '!=', $currentUser->id)
            ->where(function ($query) use ($mutualFollowIds) {
                $query->where('role', User::ADMIN_ROLE_ID)
                    ->orWhereIn('id', $mutualFollowIds);
            })
            ->orderByRaw('CASE WHEN role = ? THEN 0 ELSE 1 END', [User::ADMIN_ROLE_ID])
            ->orderBy('name')
            ->get();
    }

    /**
     * 送信者と受信者の間でチャット送信が許可されるか判定
     * - 自分自身への送信は不可
     * - 送信者または受信者のどちらかが Admin (role = 1) なら許可
     * - それ以外は相互フォローなら許可
     */
    public function canSendMessage(User $sender, User $receiver): bool
    {
        if ((int) $sender->id === (int) $receiver->id) {
            return false;
        }

        if ($sender->isAdmin() || $receiver->isAdmin()) {
            return true;
        }

        return $sender->isMutualFollow($receiver);
    }
}