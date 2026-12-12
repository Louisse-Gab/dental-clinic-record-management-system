<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Logs (Admin only; route group enforces this).
 * Read-only list of every recorded action, filterable by user, date and keyword.
 */
class LogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search'));
        $userId = $request->integer('user') ?: null;
        $from = $this->date($request->query('from'));
        $to = $this->date($request->query('to'));

        $logs = ActivityLog::query()
            ->with('user')
            ->when($userId, fn ($q) => $q->where('user_id', $userId))
            ->when($from, fn ($q) => $q->where('date_time', '>=', $from->copy()->startOfDay()))
            ->when($to, fn ($q) => $q->where('date_time', '<=', $to->copy()->endOfDay()))
            ->when($search !== '', fn ($q) => $q->where('action', 'like', "%{$search}%"))
            ->orderByDesc('date_time')
            ->orderByDesc('log_id')
            ->paginate(20)
            ->withQueryString();

        return view('logs.index', [
            'logs' => $logs,
            'users' => User::orderBy('name')->get(['id', 'name', 'role']),
            'userId' => $userId,
            'from' => $from?->toDateString(),
            'to' => $to?->toDateString(),
            'todayCount' => ActivityLog::whereDate('date_time', today())->count(),
            'filtered' => $search !== '' || $userId || $from || $to,
        ]);
    }

    private function date(?string $value): ?Carbon
    {
        if (! $value) {
            return null;
        }

        try {
            return Carbon::createFromFormat('Y-m-d', $value);
        } catch (\Throwable) {
            return null;
        }
    }
}
