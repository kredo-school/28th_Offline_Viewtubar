@extends('layouts.admin')

@section('title', 'コンテンツ管理')
@section('page-title', 'コンテンツ管理')

@section('content')
<style>
    .content-search-input {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 8px 14px 8px 38px;
        font-size: 0.9rem;
        background-color: #ffffff;
    }
    .content-search-input:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }
    .btn-prohibited-only {
        border: 1px solid #fca5a5;
        color: #dc2626;
        background-color: #fff5f5;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.875rem;
        font-weight: 500;
        white-space: nowrap;
    }
    .btn-prohibited-only:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }
    .content-tabs .nav-link {
        color: #475569;
        font-size: 0.9rem;
        font-weight: 500;
        border: 1px solid #e2e8f0;
        background-color: #f8fafc;
        margin-right: 6px;
        border-radius: 6px;
        padding: 6px 14px;
    }
    .content-tabs .nav-link.active {
        color: #1d4ed8;
        background-color: #eff6ff;
        border-color: #93c5fd;
        font-weight: 600;
    }
    .pagination-custom .page-link {
        color: #475569;
        border-radius: 6px;
        margin: 0 3px;
        border: 1px solid #e2e8f0;
    }
    .pagination-custom .page-item.active .page-link {
        background-color: #1d6ce0;
        border-color: #1d6ce0;
        color: #ffffff;
    }
</style>

<div class="dashboard-card w-100">
    <div class="mb-4">
        <h2 class="h5 fw-bold mb-0">コンテンツ管理</h2>
    </div>

    <!-- 検索バー・検索ボタン・禁止用語のみ表示 -->
    <form action="#" method="GET" class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
        <div class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 760px;">
            <div class="position-relative flex-grow-1">
                <i class="bi bi-search position-absolute top-50 start-0 translate-middle-y ms-3 text-muted"></i>
                <input
                    type="text"
                    name="keyword"
                    value="{{ request('keyword') }}"
                    class="content-search-input w-100"
                    placeholder="投稿・コメント・キーワードを検索..."
                >
            </div>
            <button type="submit" class="btn-top-search">検索</button>
        </div>

        <button type="button" class="btn-prohibited-only">
            <i class="bi bi-slash-circle me-1"></i>
            <span>禁止用語のみ表示</span>
        </button>
    </form>

    <!-- 種別タブ -->
    <ul class="nav content-tabs mb-3">
        <li class="nav-item">
            <a class="nav-link active" href="#">すべて</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">動画・投稿</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">コメント</a>
        </li>
        <li class="nav-item">
            <a class="nav-link" href="#">プロフィール</a>
        </li>
    </ul>

    <!-- コンテンツ一覧テーブル（空欄で枠のみ用意） -->
    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th style="width: 8%;">ID</th>
                    <th style="width: 18%;">YouTuber</th>
                    <th style="width: 34%;">対象コンテンツ</th>
                    <th style="width: 15%;">検出された禁止用語</th>
                    <th style="width: 12%;">投稿日</th>
                    <th style="width: 13%;">操作</th>
                </tr>
            </thead>
            <tbody>
                {{-- 後から @foreach でループ表示する場合はこの中身を置き換えます --}}
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- ページネーション枠 -->
    <div class="d-flex justify-content-center mt-4">
        <nav aria-label="ページ送り">
            <ul class="pagination pagination-custom mb-0">
                <li class="page-item disabled"><a class="page-link" href="#">&lt;</a></li>
                <li class="page-item active"><a class="page-link" href="#">1</a></li>
                <li class="page-item"><a class="page-link" href="#">2</a></li>
                <li class="page-item"><a class="page-link" href="#">3</a></li>
                <li class="page-item"><a class="page-link" href="#">&gt;</a></li>
            </ul>
        </nav>
    </div>
</div>
@endsection