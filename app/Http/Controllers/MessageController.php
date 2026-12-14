<?php

namespace App\Http\Controllers;

use App\Models\Message;
use App\Models\User;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request)
    {
        $authUser = $request->user();
        $tab = $request->query('tab', 'all'); // all | group | individual | admin

        // チャット相手一覧（自分以外のユーザー）をタブで絞り込み
        $allOtherUsers = User::where('id', '!=', $authUser->id)->get();

        $users = $allOtherUsers->filter(function ($user) use ($tab) {
            return match ($tab) {
                'group' => ($user->account_type ?? null) === 'group',
                'individual' => ($user->account_type ?? 'individual') === 'individual' && empty($user->is_admin) && (($user->role ?? null) !== 'admin'),
                'admin' => !empty($user->is_admin) || (($user->role ?? null) === 'admin'),
                default => true, // 'all'
            };
        })->values();

        // 選択中の相手ID（指定がなければ絞り込み後の最初の相手）
        $selectedUserId = (int) $request->query('user_id', $users->first()?->id ?? 0);
        $selectedUser = $users->firstWhere('id', $selectedUserId) ?? $allOtherUsers->firstWhere('id', $selectedUserId);

        // 自分と選択中ユーザーのやり取り + 一斉送信メッセージを取得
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

        // 未読を既読にする
        if ($selectedUserId > 0) {
            Message::where('sender_id', $selectedUserId)
                ->where('receiver_id', $authUser->id)
                ->whereNull('read_at')
                ->update(['read_at' => now()]);
        }

        return view('messages.index', compact('users', 'selectedUser', 'dbMessages', 'tab'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => ['nullable', 'integer', 'exists:users,id'],
            'is_broadcast' => ['nullable', 'boolean'],
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $authUser = $request->user();
        $isBroadcast = $request->boolean('is_broadcast');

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