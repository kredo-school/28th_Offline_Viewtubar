<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WithdrawController extends Controller
{
    //退会手続きの画面の表示
    public function show() {
        return view('profile.withdraw');
        }

    // 退会手続きをキャンセルして復元する処理
    public function cancel(Request $request)
    {
        $user = Auth::user();

    if(\Illuminate\Support\Facades\Schema::hasColumn('users', 'withdraw_scheduled_at')) {
        $user->withdraw_scheduled_at = null;
        $user->save();
    }

    // 復元完了メッセージを持たせてprofile.indexへ戻る
    return redirect()
        ->route('profile.index')
        ->with('status', '退会手続きをキャンセルし、アカウントを復元しました。');
    }
}
