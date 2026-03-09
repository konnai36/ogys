<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LoginLog;
use App\Models\Organization;
use Illuminate\Http\Request;

class LoginLogController extends Controller
{
    public function index(Request $request)
    {
        $query = LoginLog::query()
            ->with(['user', 'organization']);

        $query = $this->applyFilters($query, $request);

        $logs = $query
            ->orderByDesc('logged_in_at')
            ->paginate(50)
            ->withQueryString();

        $organizations = Organization::orderBy('name')->get();

        return view('admin.login-logs.index', [
            'logs' => $logs,
            'organizations' => $organizations,
            'mode' => 'system',
            'orgModel' => null,
        ]);
    }

    public function tenantIndex(Request $request, string $org)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();

        $query = LoginLog::query()
            ->with(['user', 'organization'])
            ->where('organization_id', $orgModel->id);

        $query = $this->applyFilters($query, $request, false);

        $logs = $query
            ->orderByDesc('logged_in_at')
            ->paginate(50)
            ->withQueryString();

        return view('admin.login-logs.index', [
            'logs' => $logs,
            'organizations' => collect(),
            'mode' => 'tenant',
            'orgModel' => $orgModel,
        ]);
    }

    private function applyFilters($query, Request $request, bool $allowOrganization = true)
    {
        if ($allowOrganization && $request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        if ($request->filled('provider')) {
            $query->where('provider', $request->provider);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('logged_in_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('logged_in_at', '<=', $request->date_to);
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where(function ($q) use ($keyword) {
                $q->where('provider_id', 'like', "%{$keyword}%")
                  ->orWhere('ip', 'like', "%{$keyword}%")
                  ->orWhere('user_agent', 'like', "%{$keyword}%")
                  ->orWhereHas('user', function ($uq) use ($keyword) {
                      $uq->where('name', 'like', "%{$keyword}%")
                         ->orWhere('email', 'like', "%{$keyword}%");
                  });
            });
        }

        return $query;
    }
}