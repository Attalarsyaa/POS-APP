<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use Illuminate\Http\Request;

class AuditLogController extends Controller
{
    /**
     * Display the audit logs
     */
    public function index(Request $request)
    {
        $logs = AuditLog::with('user')
            ->orderBy('created_at', 'desc');

        // Filter by model
        if ($request->filled('model')) {
            $logs->where('model', $request->model);
        }

        // Filter by action
        if ($request->filled('action')) {
            $logs->where('action', $request->action);
        }

        // Filter by user
        if ($request->filled('user_id')) {
            $logs->where('user_id', $request->user_id);
        }

        $logs = $logs->paginate(20);

        return view('audit-logs.index', compact('logs'));
    }

    /**
     * Show details of a specific log
     */
    public function show(AuditLog $log)
    {
        return view('audit-logs.show', compact('log'));
    }
}
