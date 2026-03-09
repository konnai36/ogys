@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4">
        {{ $mode === 'system' ? 'ログインログ一覧' : $orgModel->name . ' / ログインログ一覧' }}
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
                <label class="form-label">Provider</label>
                <input type="text" name="provider" value="{{ request('provider') }}" class="form-control" placeholder="line">
            </div>

            <div class="col-md-2">
                <label class="form-label">状態</label>
                <select name="status" class="form-select">
                    <option value="">すべて</option>
                    <option value="success" @selected(request('status') === 'success')>success</option>
                    <option value="failure" @selected(request('status') === 'failure')>failure</option>
                </select>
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
                <input type="text" name="keyword" value="{{ request('keyword') }}" class="form-control" placeholder="名前 / email / IP">
            </div>

            <div class="col-12">
                <button type="submit" class="btn btn-primary">検索</button>
                <a href="{{ $mode === 'system'
                    ? route('admin.login-logs.index')
                    : route('tenant.admin.login-logs.index', ['org' => $orgModel->slug]) }}"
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
                        <th>ユーザ</th>
                        <th>Provider</th>
                        <th>状態</th>
                        <th>IP</th>
                        <th>UA</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td>{{ optional($log->logged_in_at)->format('Y-m-d H:i:s') }}</td>

                            @if($mode === 'system')
                                <td>{{ $log->organization->name ?? '-' }}</td>
                            @endif

                            <td>
                                {{ $log->user->name ?? '未紐付け' }}
                                @if(!empty($log->user?->email))
                                    <div class="text-muted small">{{ $log->user->email }}</div>
                                @endif
                            </td>

                            <td>
                                {{ $log->provider ?? '-' }}
                                @if(!empty($log->provider_id))
                                    <div class="text-muted small">{{ $log->provider_id }}</div>
                                @endif
                            </td>

                            <td>
                                @if(($log->status ?? null) === 'success')
                                    <span class="badge text-bg-success">success</span>
                                @elseif(($log->status ?? null) === 'failure')
                                    <span class="badge text-bg-danger">failure</span>
                                @else
                                    <span class="badge text-bg-secondary">{{ $log->status ?? '-' }}</span>
                                @endif
                            </td>

                            <td><code>{{ $log->ip ?? '-' }}</code></td>
                            <td class="small text-muted" style="max-width: 320px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                                {{ $log->user_agent ?? '-' }}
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