@extends('layouts.admin')

@section('title', 'ユーザー管理')
@section('page-title', 'ユーザー管理')

@section('content')
<style>
    .user-search-box {
        position: relative;
        flex: 1 1 auto;
        max-width: 720px;
    }
    .user-search-icon {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #64748b;
        font-size: 0.95rem;
        pointer-events: none;
    }
    .user-search-input {
        width: 100%;
        height: 40px;
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 0 14px 0 38px;
        font-size: 0.9rem;
        color: #1e293b;
        background-color: #ffffff;
        box-sizing: border-box;
    }
    .user-search-input::placeholder {
        color: #94a3b8;
    }
    .user-search-input:focus {
        outline: none;
        border-color: #1d6ce0;
        box-shadow: 0 0 0 3px rgba(29, 108, 224, 0.15);
    }
    .btn-user-search {
        height: 40px;
        padding: 0 22px;
        background-color: #1d6ce0;
        color: #ffffff;
        border: 1px solid #1d6ce0;
        border-radius: 8px;
        font-size: 0.9rem;
        font-weight: 600;
        white-space: nowrap;
        cursor: pointer;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }
    .btn-user-search:hover {
        background-color: #1558b8;
        border-color: #1558b8;
        color: #ffffff;
    }
</style>

<div class="dashboard-card w-100">
    <div class="mb-4">
        <h2 class="h5 fw-bold mb-0">ユーザー管理</h2>
    </div>

    <form action="#" method="GET" class="d-flex align-items-center gap-2 mb-4">
        <div class="user-search-box">
            <i class="bi bi-search user-search-icon"></i>
            <input
                type="text"
                name="keyword"
                value="{{ request('keyword') }}"
                class="user-search-input"
                placeholder="ユーザー名・メールアドレスで検索..."
            >
        </div>
        <button type="submit" class="btn-user-search">検索</button>
    </form>

    <div class="table-responsive">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 7%;">ID</th>
                    <th style="width: 18%;">ユーザー名</th>
                    <th style="width: 22%;">メールアドレス</th>
                    <th style="width: 13%;">登録日</th>
                    <th style="width: 12%;">ステータス</th>
                    <th style="width: 15%;">削除理由</th>
                    <th style="width: 12%;">操作</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                    <tr>
                        <td>{{ $user->id }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <span class="user-avatar-circle" style="width: 32px; height: 32px; font-size: 0.9rem;">
                                    <i class="bi bi-person-fill"></i>
                                </span>
                                <span class="fw-medium">{{ $user->name }}</span>
                            </div>
                        </td>
                        <td>{{ $user->email }}</td>
                        <td>{{ optional($user->created_at)->format('Y/m/d') }}</td>
                        <td>有効</td>
                        <td>-</td>
                        <td>
                            <a href="#" class="btn btn-sm btn-outline-primary">詳細</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">表示できるユーザーがありません。</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection