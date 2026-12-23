<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    public const ADMIN_ROLE_ID = 1;
    public const YOUTUBER_ROLE_ID = 2;

    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'withdraw_scheduled_at' => 'datetime', 
        ];
    }

    /**
     * Adminかどうか判定（1ならtrue）
     */
    public function isAdmin(): bool
    {
        return (int) $this->role === self::ADMIN_ROLE_ID;
    }

    /**
     * YouTuberかどうか判定（2ならtrue）
     */
    public function isYouTuber(): bool
    {
        return (int) $this->role === self::YOUTUBER_ROLE_ID;
    }

    /**
     * 自分がフォローしているユーザー一覧
     * ※ follows テーブルの外部キー名が異なる場合は第3・第4引数を変更してください
     */
    public function followings(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'follows',
            'follower_id',
            'following_id'
        )->withTimestamps();
    }

    /**
     * 自分をフォローしているユーザー一覧
     */
    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(
            self::class,
            'follows',
            'following_id',
            'follower_id'
        )->withTimestamps();
    }

    public function isFollowing(self $target): bool
    {
        return $this->followings()->where('users.id', $target->id)->exists();
    }

    public function isFollowedBy(self $target): bool
    {
        return $this->followers()->where('users.id', $target->id)->exists();
    }

    public function isMutualFollow(self $target): bool
    {
        if ((int) $this->id === (int) $target->id) {
            return false;
        }

        return $this->isFollowing($target) && $this->isFollowedBy($target);
    }

    /**
     * 指定相手とチャットできるか
     * - 自分または相手がAdmin(1)ならOK
     * - 相互フォローならOK
     */
    public function canChatWith(self $target): bool
    {
        if ((int) $this->id === (int) $target->id) {
            return false;
        }

        if ($this->isAdmin() || $target->isAdmin()) {
            return true;
        }

        return $this->isMutualFollow($target);
    }

    // app/Models/User.php に追加

    /**
     * 相互フォローしているユーザーIDの配列
     */
    public function mutualFollowIds(): array
    {
        $followingIds = $this->followings()->pluck('users.id')->all();
        $followerIds  = $this->followers()->pluck('users.id')->all();

        return array_values(array_intersect($followingIds, $followerIds));
    }

    /**
     * チャット可能な相手ユーザー（相互フォロー + Admin）のクエリ
     */
    public function chatPartnersQuery()
    {
        $allowedIds = $this->mutualFollowIds();

        return self::query()
            ->where('id', '!=', $this->id)
            ->where(function ($query) use ($allowedIds) {
                if (!empty($allowedIds)) {
                    $query->whereIn('id', $allowedIds);
                } else {
                    $query->whereRaw('1 = 0');
                }

                // 自分がAdminなら全ユーザー（または必要なら対象を絞る）、相手がAdminならOK
                if (!$this->isAdmin()) {
                    $query->orWhere('role', self::ADMIN_ROLE_ID);
                }
            });
    }
}
