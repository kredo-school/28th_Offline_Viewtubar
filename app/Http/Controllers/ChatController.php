<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use App\Services\ChatEligibilityService;
use Illuminate\Http\Request;

class ChatController extends Controller
{
    public function __construct(
        private readonly ChatEligibilityService $chatEligibility
    ) {}

    public function index(Request $request)
    {
        /** @var User $authUser */
        $authUser = $request->user();
        $tab = $request->query('tab', 'all'); // all | group | individual | admin

        // 1. チャット可能な相手（Admin=1 または 相互フォロー）を取得
        $eligibleUsers = $this->chatEligibility->getAllowedChatUsers($authUser);

        // 2. タブで絞り込み（Admin判定は role = 1 に統一）
        $users = $eligibleUsers->filter(function (User $user) use ($tab) {
            return match ($tab) {
                'group' => ($user->account_type ?? null) === 'group',
                'individual' => ($user->account_type ?? 'individual') === 'individual' && ! $user->isAdmin(),
                'admin' => $user->isAdmin(),
                default => true, // 'all'
            };
        })->values();

        // 3. 選択中の相手ID（指定がなければ絞り込み後の最初の相手）
        $selectedUserId = (int) $request->query('user_id', $users->first()?->id ?? 0);
        $selectedUser = $users->firstWhere('id', $selectedUserId)
            ?? $eligibleUsers->firstWhere('id', $selectedUserId);

        // 4. 自分と選択中ユーザーのやり取り + 一斉送信メッセージを取得
        $dbMessages = Message::with(['sender', 'receiver'])
            ->where(function ($query) use ($authUser, $selectedUserId) {
                $query->where(function ($q) use ($authUser, $selectedUserId) {
                    $q->where('sender_id', $authUser->id)
                        ->where('receiver_id', $selectedUserId);
                })->orWhere(function ($q) use ($authUser, $selectedUserId) {
                    $q->where('sender_id', $selectedUserId)
                        ->where('receiver_id', $authUser->id);
                })->orWhere('is_broadcast', true);
            })
            ->orderBy('created_at')
            ->get();

        // 5. 未読を既読にする
        if ($selectedUserId > 0) {
            Message::where('sender_id', $selectedUserId)
                ->where('receiver_id', $authUser->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        // 6. 選択中相手と送信可能か（ビュー側の表示制御用）
        $canChat = $selectedUser
            ? $this->chatEligibility->canSendMessage($authUser, $selectedUser)
            : false;

        return view('modal.chat', compact('users', 'selectedUser', 'dbMessages', 'tab', 'canChat'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => ['nullable', 'integer', 'exists:users,id'],
            'is_broadcast' => ['nullable', 'boolean'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        /** @var User $authUser */
        $authUser = $request->user();
        $isBroadcast = $request->boolean('is_broadcast');

        // 一斉送信は Admin (role = 1) のみ許可
        if ($isBroadcast) {
            if (! $authUser->isAdmin()) {
                abort(403, '一斉送信はAdminのみ実行できます。');
            }
        } else {
            if (empty($validated['receiver_id'])) {
                return back()->withErrors(['receiver_id' => '送信相手を選択してください。']);
            }

            /** @var User $receiver */
            $receiver = User::findOrFail((int) $validated['receiver_id']);

            // 相互フォロー または Admin(1) 以外からの送信をブロック
            if (! $this->chatEligibility->canSendMessage($authUser, $receiver)) {
                abort(403, '相互フォローの相手、またはAdminとだけチャットできます。');
            }
        }

        Message::create([
            'sender_id' => $authUser->id,
            'receiver_id' => $isBroadcast ? null : ($validated['receiver_id'] ?? null),
            'is_broadcast' => $isBroadcast,
            'body' => $validated['body'],
            'read_at' => null,
        ]);

        return redirect()->route('messages.index', [
            'user_id' => $validated['receiver_id'] ?? null,
        ]);
    }
}