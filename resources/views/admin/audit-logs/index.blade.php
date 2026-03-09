@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">
        {{ $mode === 'system' ? '監査ログ一覧' : $orgModel->name . ' / 監査ログ一覧' }}
    </h1>

    <form method="GET" class="card card-body mb-4">
        <div class="row g-3">
            @if($mode === 'system')
                <div class="col-md-3">
                    <label class="form-label">テナント</label>
                    <select name="organization_id" class="form-select">
                        <option value="">すべて</option>
                        @foreach($organizations as $organization)
                            <option value="{{ $organization->id }}" @selected(request('organization_id') == $organization->id)>
                                {{ $organization->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            @endif

            <div class="col-md-2">
                <label class="form-label">Action</label>
                <input type="text" name="action" value="{{ request('action') }}" class="form-control" placeholder="reservation.">
            </div>

            <div class="col-md-2">
                <label class="form-label">Target Type</label>
                <input type="text" name="target_type" value="{{ request('target_type') }}" class="form-control" placeholder="Reservation">
            </div>

            <div class="col-md-2">
                <label class="form-label">開始日</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="form-control">
            </div>

            <div class="col-md-2">
                <label class="form-label">終了日</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label">キーワード</label>
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="action / actor / IP">
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">検索</button>
                <a href="{{ $mode === 'system'
                    ? route('admin.audit-logs.index')
                    : route('tenant.admin.audit-logs.index', ['org' => $orgModel->slug]) }}"
                   class="btn btn-outline-secondary">クリア</a>
            </div>
        </div>
    </form>

    <div class="card">
        <div class="table-responsive">
            <table class="table table-sm table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th>日時</th>
                        @if($mode === 'system')
                            <th>テナント</th>
                        @endif
                        <th>実行者</th>
                        <th>Action</th>
                        <th>Target</th>
                        <th>IP</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ optional($log->created_at)->format('Y-m-d H:i:s') }}</td>

                            @if($mode === 'system')
                                <td>{{ $log->organization->name ?? '-' }}</td>
                            @endif

                            <td>
                                {{ $log->actor->name ?? 'system/unknown' }}
                                @if(!empty($log->actor?->email))
                                    <div class="text-muted small">{{ $log->actor->email }}</div>
                                @endif
                            </td>

                            <td><code>{{ $log->action }}</code></td>

                            <td>
                                {{ $log->target_type ?? '-' }}#{{ $log->target_id ?? '-' }}
                            </td>

                            <td><code>{{ $log->ip ?? '-' }}</code></td>

                            <td>
                                <a href="{{ $mode === 'system'
                                    ? route('admin.audit-logs.show', $log)
                                    : route('tenant.admin.audit-logs.show', ['org' => $orgModel->slug, 'auditLog' => $log->id]) }}"
                                   class="btn btn-sm btn-outline-primary">
                                    詳細
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="{{ $mode === 'system' ? 7 : 6 }}" class="text-center text-muted py-4">
                                データがありません
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-3">
        {{ $logs->links() }}
    </div>
</div>
@endsection