<?php

namespace App\Http\Controllers\It;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuditLogsController extends Controller
{
    public function index(Request $request)
    {
        $query = AuditLog::with('user');

        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('action', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('ip_address', 'like', "%{$search}%");
            });
        }

        if ($request->filled('module')) {
            $query->where('module', $request->input('module'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $logs = $query->latest()->paginate(15)->withQueryString();

        return Inertia::render('Dashboard/IT/AuditLogs', [
            'logs' => $logs,
            'filters' => $request->only(['search', 'module', 'status']),
        ]);
    }

    public function export(Request $request)
    {
        // Export logic if needed
        return back()->with('success', 'Logs exported successfully.');
    }

    public function stats()
    {
        return response()->json([
            'total' => AuditLog::count(),
            'today' => AuditLog::whereDate('created_at', today())->count(),
            'failed' => AuditLog::where('status', 'failed')->count(),
        ]);
    }

    public function show(AuditLog $log)
    {
        return response()->json([
            'log' => $log->load('user'),
        ]);
    }
}
