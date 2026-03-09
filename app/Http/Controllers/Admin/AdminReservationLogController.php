<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ReservationLog;

class AdminReservationLogController extends Controller
{
    public function index()
    {
        $logs = ReservationLog::with(['user', 'actor', 'eventDay'])
            ->latest('acted_at')
            ->paginate(100);

        return view('admin.reservation_logs.index', compact('logs'));
    }
}