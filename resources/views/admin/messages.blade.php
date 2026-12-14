@extends('layouts.admin')

@section('title', 'メッセージ管理')
@section('page-title', 'メッセージ管理')

@section('content')
<style>
    .msg-mode-tabs {
        display: inline-flex;
        background-color: #e2e8f0;
        border-radius: 8px;
        padding: 3px;
        gap: 4px;
    }
    .msg-mode-btn {
        border: none;
        background: transparent;
        color: #475569;
        font-size: 0.875rem;
        font-weight: 500;
        padding: 6px 14px;
        border-radius: 6px;
        cursor: pointer;
    }
    .msg-mode-btn.active {
        background-color: #1d6ce0;
        color: #ffffff;
        font-weight: 600;
    }
    .msg-form-label {
        font-size: 0.875rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 6px;
        display: block;
    }
    .msg-control {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        padding: 9px 12px;
        font-size: 0.9rem;
        background-color: #ffffff;
        width: 100%;
    }
    .msg-control:focus {
        outline: none;
        border-color: #2563eb;
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }
    .msg-editor-box {
        border: 1px solid #cbd5e1;
        border-radius: 8px;
        overflow: hidden;
        background-color: #ffffff;
    }
    .msg-editor-toolbar {
        background-color: #f8fafc;
        border-bottom: 1px solid #e2e8f0;
        padding: 8px 12px;
        display: flex;
        align-items: center;
        gap: 10px;
        color: #475569;
    }
    .msg-editor-toolbar button {
        border: none;
        background: transparent;
        color: #475569;
        padding: 2px 6px;
        border-radius: 4px;
    }
    .msg-editor-toolbar button:hover {
        background-color: #e2e8f0;
        color: #1e293b;
    }
    .msg-editor-textarea {
        border: none;
        width: 100%;
        min-height: 180px;
        padding: 12px;
        font-size: 0.9rem;
        resize: vertical;
    }
    .msg-editor-textarea:focus {
        outline: none;
    }
    .btn-attach-file {
        border: 1px solid #cbd5e1;
        background-color: #f8fafc;
        color: #334155;
        border-radius: 8px;
        padding: 8px 14px;
        font-size: 0.875rem;
        font-weight: 500;
    }
    .btn-attach-file:hover {
        background-color: #f1f5f9;
    }
    .btn-msg-cancel {
        border: 1px solid #cbd5e1;
        background-color: #ffffff;
        color: #334155;
        border-radius: 8px;
        padding: 9px 18px;
        font-size: 0.9rem;
        font-weight: 500;
    }
    .btn-msg-send {
        border: none;
        background-color: #1d6ce0;
        color: #ffffff;
        border-radius: 8px;
        padding: 9px 20px;
        font-size: 0.9rem;
        font-weight: 600;
    }
    .btn-msg-send:hover {
        background-color: #1558bd;
    }
</style>

<div class="w-100">
    <div class="mb-3">
        <h2 class="h5 fw-bold mb-3">メッセージ管理</h2>

        <!-- 配信種別タブ（枠のみ） -->
        <div class="msg-mode-tabs">
            <button type="button" class="msg-mode-btn active">スタッフからのお知らせ配信</button>
            <button type="button" class="msg-mode-btn">違反者への個別メッセージ</button>
        </div>
    </div>

    <!-- 新規メッセージ作成カード -->
    <div class="dashboard-card w-100">
        <h3 class="h6 fw-bold mb-4">新規メッセージ作成</h3>

        <form action="#" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- 配信対象 -->
            <div class="mb-3">
                <label class="msg-form-label">配信対象（宛先選択）</label>
                <div class="d-flex flex-wrap gap-4 pt-1">
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="target_type" id="targetAll" value="all" checked>
                        <label class="form-check-label" for="targetAll">全ユーザー</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="target_type" id="targetCreator" value="creator">
                        <label class="form-check-label" for="targetCreator">クリエイターのみ</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="target_type" id="targetViewer" value="viewer">
                        <label class="form-check-label" for="targetViewer">視聴者のみ</label>
                    </div>
                    <div class="form-check">
                        <input class="form-check-input" type="radio" name="target_type" id="targetViolation" value="violation">
                        <label class="form-check-label" for="targetViolation">特定の違反ユーザー</label>
                    </div>
                </div>
            </div>

            <!-- 宛先ユーザーIDまたはグループ -->
            <div class="mb-3">
                <label for="targetUsers" class="msg-form-label">宛先ユーザーIDまたはグループ</label>
                <input type="text" id="targetUsers" name="target_users" class="msg-control" value="">
            </div>

            <!-- テンプレート選択 -->
            <div class="mb-3">
                <label for="templateId" class="msg-form-label">テンプレート選択</label>
                <select id="templateId" name="template_id" class="msg-control">
                    <option value=""></option>
                </select>
            </div>

            <!-- 件名 -->
            <div class="mb-3">
                <label for="subject" class="msg-form-label">件名</label>
                <input type="text" id="subject" name="subject" class="msg-control" value="">
            </div>

            <!-- 本文 -->
            <div class="mb-3">
                <label for="body" class="msg-form-label">本文</label>
                <div class="msg-editor-box">
                    <div class="msg-editor-toolbar">
                        <button type="button" aria-label="太字"><i class="bi bi-type-bold"></i></button>
                        <button type="button" aria-label="斜体"><i class="bi bi-type-italic"></i></button>
                        <button type="button" aria-label="リンク"><i class="bi bi-link-45deg"></i></button>
                        <button type="button" aria-label="箇条書き"><i class="bi bi-list-ul"></i></button>
                        <button type="button" aria-label="番号付きリスト"><i class="bi bi-list-ol"></i></button>
                    </div>
                    <textarea id="body" name="body" class="msg-editor-textarea"></textarea>
                </div>
            </div>

            <!-- 添付ファイル -->
            <div class="mb-4">
                <label class="msg-form-label">
                    <span>添付ファイル（画像・ファイル選択）</span>
                    <i class="bi bi-paperclip text-muted ms-1"></i>
                </label>
                <div>
                    <label class="btn-attach-file mb-0" style="cursor: pointer;">
                        <i class="bi bi-plus me-1"></i>
                        <span>ファイルを追加（最大5MB）</span>
                        <input type="file" name="attachment" class="d-none">
                    </label>
                </div>
            </div>

            <!-- アクションボタン -->
            <div class="d-flex justify-content-end gap-2 pt-2">
                <button type="button" class="btn-msg-cancel">キャンセル</button>
                <button type="submit" class="btn-msg-send">
                    <i class="bi bi-send me-1"></i>
                    <span>メッセージを送信する</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
```[cite: 5]

---

### 左サイドバー（`layouts/admin.blade.php`）との紐づけ例
サイドバーのメッセージ用アイコン（`<i class="bi bi-chat-dots"></i>` など）を `admin/messages` に向ける場合は、該当リンクを以下のようにしておくと遷移できます。

```blade
<a href="{{ url('/admin/messages') }}" class="nav-link-custom {{ request()->is('admin/messages*') ? 'active' : '' }}">
    <i class="bi bi-chat-dots"></i>
    <span>メッセージ管理</span>
</a>