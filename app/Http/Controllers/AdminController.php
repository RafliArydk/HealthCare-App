<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Chat;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard(Request $request)
    {
        $totalUsers = User::where('role', 'user')->count();
        $totalScans = Scan::count();
        $totalRejected = Scan::where('status', 'rejected')->count();
        $totalChats = Chat::count();
        $recentLogs = AuditLog::with('user')->latest()->take(5)->get();
        $dailyActivity = $this->dailyActivity();
        $distribution = [
            'obat' => Scan::where('type', 'obat')->count(),
            'luka' => Scan::where('type', 'luka')->count(),
            'chat' => $totalChats,
        ];

        return view('admin.dashboard', compact('totalUsers', 'totalScans', 'totalRejected', 'totalChats', 'dailyActivity', 'distribution', 'recentLogs'));
    }

    public function monitoring(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:accepted,rejected'],
        ]);
        $query = Scan::with('user')->latest();
        $this->applyScanFilters($query, $filters);
        $scans = $query->paginate(20)->withQueryString();
        $totalScans = Scan::count();
        $todayScans = Scan::whereDate('created_at', today())->count();
        $successfulScans = Scan::where('status', 'accepted')->count();
        $rejectedScans = Scan::where('status', 'rejected')->count();
        $activeChats = Chat::where('created_at', '>=', now()->subMinutes(30))->count();

        return view('admin.monitoring', compact('scans', 'totalScans', 'todayScans', 'successfulScans', 'rejectedScans', 'activeChats', 'filters'));
    }

    public function users(Request $request)
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'from' => ['nullable', 'date'],
        ]);
        $query = User::where('role', 'user')->latest();
        if (! empty($filters['search'])) {
            $query->where(function ($builder) use ($filters) {
                $builder->where('name', 'like', '%'.$filters['search'].'%')
                    ->orWhere('email', 'like', '%'.$filters['search'].'%');
            });
        }
        if (! empty($filters['from'])) {
            $query->whereDate('created_at', '>=', $filters['from']);
        }
        $users = $query->paginate(20)->withQueryString();
        $totalUsers = User::where('role', 'user')->count();
        $activeUsers = User::where('role', 'user')->where('updated_at', '>=', now()->subDays(30))->count();
        $newUsers = User::where('role', 'user')->where('created_at', '>=', now()->subDays(7))->count();

        return view('admin.users', compact('users', 'totalUsers', 'activeUsers', 'newUsers', 'filters'));
    }

    public function reports(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'period' => ['nullable', 'in:7d,1m,1y,all'],
        ]);
        $period = empty($filters['from']) && empty($filters['to']) ? ($filters['period'] ?? '7d') : null;
        $today = Carbon::today();
        $end = ! empty($filters['to']) ? Carbon::parse($filters['to'])->endOfDay() : now()->endOfDay();

        if (! empty($filters['from'])) {
            $start = Carbon::parse($filters['from'])->startOfDay();
        } elseif ($period === 'all') {
            $firstActivity = collect([Scan::min('created_at'), Chat::min('created_at')])
                ->filter()
                ->sort()
                ->first();
            $start = $firstActivity ? Carbon::parse($firstActivity)->startOfDay() : $today->copy();
        } elseif ($period === '1m') {
            $start = $today->copy()->subDays(29);
        } elseif ($period === '1y') {
            $start = $today->copy()->startOfMonth()->subMonths(11);
        } else {
            $start = $today->copy()->subDays(6);
        }

        $scanQuery = Scan::whereBetween('created_at', [$start, $end]);
        $chatQuery = Chat::whereBetween('created_at', [$start, $end]);
        $totalActivities = (clone $scanQuery)->count() + (clone $chatQuery)->count();
        $accepted = (clone $scanQuery)->where('status', 'accepted')->count();
        $rejected = (clone $scanQuery)->where('status', 'rejected')->count();
        $distribution = [
            'obat' => (clone $scanQuery)->where('type', 'obat')->count(),
            'luka' => (clone $scanQuery)->where('type', 'luka')->count(),
        ];
        $granularity = in_array($period, ['1y', 'all'], true) ? 'month' : 'day';
        $dailyActivity = $this->dailyActivity($start, $end, $granularity);
        $periodTitle = match ($period) {
            '1m' => 'Aktivitas 1 bulan terakhir',
            '1y' => 'Aktivitas 1 tahun terakhir',
            'all' => 'Aktivitas sepanjang waktu',
            default => $period === null ? 'Aktivitas rentang tanggal' : 'Aktivitas 7 hari terakhir',
        };
        $exportFilters = ['from' => $start->toDateString(), 'to' => $end->toDateString()];

        return view('admin.reports', compact('totalActivities', 'accepted', 'rejected', 'distribution', 'dailyActivity', 'filters', 'period', 'periodTitle', 'exportFilters'));
    }

    public function exportCsv(Request $request)
    {
        $filters = $request->validate([
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);
        $scans = Scan::whereIn('status', ['accepted', 'success'])
            ->where('consent_training', true)
            ->whereNotNull('cnn_label')
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->whereDate('created_at', '<=', $to))
            ->orderBy('id');

        $filename = 'dataset_healthcare_'.date('Ymd_His').'.csv';

        // Gunakan stream untuk efisiensi memori
        return response()->streamDownload(function () use ($scans) {
            $handle = fopen('php://output', 'w');

            // Header CSV (Kolom-kolom yang dibutuhkan untuk training)
            fputcsv($handle, ['scan_id', 'image_filename', 'label', 'confidence_score', 'created_at']);

            foreach ($scans->cursor() as $scan) {
                fputcsv($handle, [
                    $scan->id,
                    basename($scan->image_path), // Ambil nama filenya saja
                    $scan->cnn_label,
                    $scan->confidence_score,
                    $scan->created_at,
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$filename.'"',
        ]);
    }

    private function applyScanFilters($query, array $filters): void
    {
        if (! empty($filters['search'])) {
            $query->where(function ($builder) use ($filters) {
                $builder->where('cnn_label', 'like', '%'.$filters['search'].'%')
                    ->orWhere('type', 'like', '%'.$filters['search'].'%')
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', '%'.$filters['search'].'%')->orWhere('email', 'like', '%'.$filters['search'].'%'));
            });
        }
        $this->applyDateFilters($query, $filters);
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }
    }

    private function applyDateFilters($query, array $filters): void
    {
        $query->when($filters['from'] ?? null, fn ($builder, $from) => $builder->whereDate('created_at', '>=', $from))
            ->when($filters['to'] ?? null, fn ($builder, $to) => $builder->whereDate('created_at', '<=', $to));
    }

    private function dailyActivity(?Carbon $start = null, ?Carbon $end = null, string $granularity = 'day'): array
    {
        if ($end === null) {
            $end = Carbon::today()->endOfDay();
        }
        if ($start === null) {
            $start = $end->copy()->subDays(6)->startOfDay();
        }

        $bucketExpression = match (DB::connection()->getDriverName()) {
            'mysql' => $granularity === 'month' ? "DATE_FORMAT(created_at, '%Y-%m-01')" : 'DATE(created_at)',
            'sqlite' => $granularity === 'month' ? "strftime('%Y-%m-01', created_at)" : 'DATE(created_at)',
            default => $granularity === 'month' ? "DATE_TRUNC('month', created_at)::date" : 'DATE(created_at)',
        };

        $scans = Scan::query()
            ->selectRaw($bucketExpression.' as activity_bucket, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('activity_bucket')
            ->pluck('total', 'activity_bucket');
        $chats = Chat::query()
            ->selectRaw($bucketExpression.' as activity_bucket, COUNT(*) as total')
            ->whereBetween('created_at', [$start, $end])
            ->groupBy('activity_bucket')
            ->pluck('total', 'activity_bucket');

        $cursor = $granularity === 'month' ? $start->copy()->startOfMonth() : $start->copy()->startOfDay();
        $lastBucket = $granularity === 'month' ? $end->copy()->startOfMonth() : $end->copy()->startOfDay();
        $activities = [];

        while ($cursor->lessThanOrEqualTo($lastBucket)) {
            $key = $cursor->toDateString();
            $activities[] = [
                'label' => $granularity === 'month' ? $cursor->format('M y') : $cursor->format($start->diffInDays($end) <= 6 ? 'D' : 'j M'),
                'date' => $key,
                'scans' => (int) ($scans[$key] ?? 0),
                'chats' => (int) ($chats[$key] ?? 0),
            ];
            $granularity === 'month' ? $cursor->addMonth() : $cursor->addDay();
        }

        return $activities;
    }
}
