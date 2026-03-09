<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Models\Organization;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::query()
            ->with(['actor', 'organization']);

        $query = $this->applyFilters($query, $request);

        $logs = $query
            ->orderByDesc('created_at')
            ->paginate(50)
            ->withQueryString();

        $organizations = Organization::orderBy('name')->get();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'organizations' => $organizations,
            'mode' => 'system',
            'orgModel' => null,
        ]);
    }

    public function show(AuditLog $auditLog)
    {
        $auditLog->load(['actor', 'organization']);

        return view('admin.audit-logs.show', [
            'log' => $auditLog,
            'mode' => 'system',
            'orgModel' => null,
        ]);
    }

    public function tenantIndex(Request $request, string $org)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();

        $query = AuditLog::query()
            ->with(['actor', 'organization'])
            ->where('organization_id', $orgModel->id);

        $query = $this->applyFilters($query, $request, false);

        $logs = $query
            ->orderByDesc('created_at')
            ->paginate(50)
            ->withQueryString();

        return view('admin.audit-logs.index', [
            'logs' => $logs,
            'organizations' => collect(),
            'mode' => 'tenant',
            'orgModel' => $orgModel,
        ]);
    }

    public function tenantShow(string $org, AuditLog $auditLog)
    {
        $orgModel = Organization::where('slug', $org)->firstOrFail();

        abort_unless((int) $auditLog->organization_id === (int) $orgModel->id, 404);

        $auditLog->load(['actor', 'organization']);

        return view('admin.audit-logs.show', [
            'log' => $auditLog,
            'mode' => 'tenant',
            'orgModel' => $orgModel,
        ]);
    }

    private function applyFilters($query, Request $request, bool $allowOrganization = true)
    {
        if ($allowOrganization && $request->filled('organization_id')) {
            $query->where('organization_id', $request->integer('organization_id'));
        }

        if ($request->filled('action')) {
            $query->where('action', 'like', $request->action . '%');
        }

        if ($request->filled('target_type')) {
            $query->where('target_type', $request->target_type);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);

            $query->where(function ($q) use ($keyword) {
                $q->where('action', 'like', "%{$keyword}%")
                  ->orWhere('target_type', 'like', "%{$keyword}%")
                  ->orWhere('target_id', 'like', "%{$keyword}%")
                  ->orWhere('ip', 'like', "%{$keyword}%")
                  ->orWhereHas('actor', function ($aq) use ($keyword) {
                      $aq->where('name', 'like', "%{$keyword}%")
                         ->orWhere('email', 'like', "%{$keyword}%");
                  });
            });
        }

        return $query;
    }
}