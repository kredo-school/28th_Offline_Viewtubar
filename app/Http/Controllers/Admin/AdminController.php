<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;


class AdminController extends Controller
{
    private function checkAdmin(): void
    {
        $user = Auth::user();

        if (! $user || (int) $user->role_id !== User::ADMIN_ROLE_ID) {
            abort(403, '管理者権限がありません。');
        }
    }

    public function home()
    {
        $this->checkAdmin();

        return view('admin.home');
    }

    public function contents()
    {
        $this->checkAdmin();

        return view('admin.contents');
    }

    public function messages()
    {
        $this->checkAdmin();

        return view('admin.messages');
    }

    public function users()
    {
        $this->checkAdmin();

        // まずは表示確認用にデータを取得（あとで検索・ステータス絞り込みやDBカラムに合わせて調整できます）
        $users = User::orderBy('id')->paginate(10);

        return view('admin.users', compact('users'));
    }
}
