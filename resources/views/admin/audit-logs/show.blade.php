@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mb-0">監査ログ詳細</h1>

        <a href="{{ $mode === 'system'
            ? route('admin.audit-logs.index')
            : route('tenant.admin.audit-logs.index', ['org' => $orgModel->slug]) }}"
           class="btn btn-outline-secondary">
            一覧へ戻る
        </a>
    </div>

    <div class="card mb-4">
        <div class="card-body">
            <dl class="row mb-0">
                @if($mode === 'system')
                    <dt class="col-sm-3">テナント</dt>
                    <dd class="col-sm-9">{{ $log->organization->name ?? '-' }}</dd>
                @endif

                <dt class="col-sm-3">日時</dt>
                <dd class="col-sm-9">{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</dd>

                <dt class="col-sm-3">実行者</dt>
                <dd class="col-sm-9">
                    {{ $log->actor->name ?? 'system/unknown' }}
                    @if(!empty($log->actor?->email))
                        <div class="text-muted small">{{ $log->actor->email }}</div>
                    @endif
                </dd>

                <dt class="col-sm-3">Action</dt>
                <dd class="col-sm-9"><code>{{ $log->action }}</code></dd>

                <dt class="col-sm-3">Target</dt>
                <dd class="col-sm-9">{{ $log->target_type ?? '-' }}#{{ $log->target_id ?? '-' }}</dd>

                <dt class="col-sm-3">IP</dt>
                <dd class="col-sm-9"><code>{{ $log->ip ?? '-' }}</code></dd>

                <dt class="col-sm-3">User Agent</dt>
                <dd class="col-sm-9"><small>{{ $log->user_agent ?? '-' }}</small></dd>
            </dl>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">Before</div>
                <div class="card-body">
                    <pre class="mb-0" style="white-space: pre-wrap;">{{ json_encode($log->before_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header">After</div>
                <div class="card-body">
                    <pre class="mb-0" style="white-space: pre-wrap;">{{ json_encode($log->after_json, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) }}</pre>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection