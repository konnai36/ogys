<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PageLog;

class AdminPageLogController extends Controller
{
    public function index()
    {
        $logs = PageLog::with('user')
            ->latest('accessed_at')
            ->paginate(100);

        return view('admin.pages.index', compact('logs'));
    }
}