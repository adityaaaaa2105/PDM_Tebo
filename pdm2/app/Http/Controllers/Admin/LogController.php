<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;

class LogController extends Controller
{
    public function index()
    {
        $query = ActivityLog::with('user')->latest();

        if ($search = request('q')) {
            $query->where('keterangan', 'like', "%{$search}%")
                  ->orWhere('tabel', 'like', "%{$search}%");
        }

        $logs = $query->paginate(25)->appends(request()->query());

        return view('admin.log.index', compact('logs'));
    }
}
