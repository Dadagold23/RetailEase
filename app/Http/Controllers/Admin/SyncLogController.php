<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SyncLog;

class SyncLogController extends Controller
{
    public function index()
    {
        $syncLogs = SyncLog::with(['tenant', 'store', 'device'])->latest()->paginate(20);
        return view('admin.sync-logs.index', compact('syncLogs'));
    }

    public function show(SyncLog $syncLog)
    {
        $syncLog->load(['tenant', 'store', 'device']);
        return view('admin.sync-logs.show', compact('syncLog'));
    }
}
