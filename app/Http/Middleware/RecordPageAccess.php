<?php

namespace App\Http\Middleware;

use App\Services\AuditLogService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RecordPageAccess
{
    public function __construct(
        private AuditLogService $auditLogService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->isMethod('get') && !$request->expectsJson()) {
            $this->auditLogService->logPage($request);
        }

        return $response;
    }
}