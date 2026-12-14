@extends('layouts.admin')

@section('title', 'ユーザー管理')
@section('page-title', 'ユーザー管理')

@section('content')
<div class="dashboard-card w-100">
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