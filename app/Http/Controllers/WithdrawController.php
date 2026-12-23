<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    // テスト時なので今「６０」　本番は「１」に書き換える
    public const GRACE_PERIOD_DAYS = 60;

    // 1. 退会手続き画面の表示
    public function show()
    {
        $user = Auth::user();
        $days = self::GRACE_PERIOD_DAYS;

        // すでに退会申請中かどうか判定
        $isWithdrawing = !is_null($user->withdraw_scheduled_at);

        // 削除予定日（申請中ならDBの日時、まだなら「今から1日後」を計算）
        $scheduledAt = $isWithdrawing
            ? \Carbon\Carbon::parse($user->withdraw_scheduled_at)
            : now()->addDays($days);

        // 残り日数を計算（切り上げ・最低0日）
        $remainingDays = max(0, (int) ceil(now()->floatDiffInDays($scheduledAt, false)));

        return view('profile.withdraw', [
            'days'          => $days,
            'isWithdrawing' => $isWithdrawing,
            'scheduledAt'   => $scheduledAt,
            'remainingDays' => $remainingDays,
        ]);
    }

    // 2. 退会を申し込む処理（猶予期間をスタートする）
    public function requestWithdraw(Request $request)
    {
        $user = Auth::user();
        $user->withdraw_scheduled_at = now()->addDays(self::GRACE_PERIOD_DAYS);
        $user->save();

        return redirect()
            ->route('profile.withdraw')
            ->with('status', '退会申請を受け付けました。猶予期間に入ります。');
    }

    // 3. 退会手続きをキャンセルして復元する処理
    public function cancel(Request $request)
    {
        $user = Auth::user();
        $user->withdraw_scheduled_at = null;
        $user->save();

        return redirect()
            ->route('profile.index')
            ->with('status', '退会手続きをキャンセルし、アカウントを復元しました。');
    }
}