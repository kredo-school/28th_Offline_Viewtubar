@extends('layouts.admin')

@section('title', '管理者ダッシュボード')
@section('page-title', '管理者ダッシュボード')

@section('content')
<div class="dashboard-card w-100">
    <div class="mb-3">
        <h2 class="h6 fw-bold mb-1">最近のクリエイター登録</h2>
        <small class="text-muted">(users / creator_profiles)</small>
    </div>

    <div class="table-responsive">
        <table class="table table-custom mb-0">
            <thead>
                <tr>
                    <th style="width: 35%;">YouTuber名</th>
                    <th style="width: 25%;">カテゴリ</th>
                    <th style="width: 20%;">登録日</th>
                    <th style="width: 20%;">ステータス</th>
                </tr>
            </thead>
            <tbody>
                {{-- 後から @foreach でループ表示する場合はこの中身を置き換えます --}}
                <tr>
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
                </tr>
                <tr>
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
                </tr>
                <tr>
                    <td></td>
                    <td></td>
                    <td></td>
                    <td></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>
@endsection