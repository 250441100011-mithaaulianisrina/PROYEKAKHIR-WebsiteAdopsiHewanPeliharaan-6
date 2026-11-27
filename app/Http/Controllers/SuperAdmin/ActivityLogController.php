<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    /**
     * Menampilkan riwayat aktivitas sistem dengan filter.
     */
    public function index(Request $request)
    {
        $search = $request->query('q');
        $userId = $request->query('user_id', 'all');
        $role = $request->query('role', 'all');
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $query = ActivityLog::with('user');

        if (!empty($search)) {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                    ->orWhere('action', 'like', "%{$search}%")
                    ->orWhere('user_name', 'like', "%{$search}%")
                    ->orWhere('subject_type', 'like', "%{$search}%");
            });
        }

        if ($userId !== 'all' && !empty($userId)) {
            $query->where('user_id', $userId);
        }

        if ($role !== 'all' && !empty($role)) {
            $query->where('role', $role);
        }

        if (!empty($dateFrom)) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        if (!empty($dateTo)) {
            $query->whereDate('created_at', '<=', $dateTo);
        }

        $logs = $query->latest()->paginate(25)->withQueryString();
        $users = User::orderBy('name')->get(['id', 'name']);

        return view('super-admin.activity-logs.index', compact(
            'logs',
            'users',
            'search',
            'userId',
            'role',
            'dateFrom',
            'dateTo'
        ));
    }
}
