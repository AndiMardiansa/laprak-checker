<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Evaluation;
use App\Models\Report;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Menampilkan dashboard analitik dan statistik evaluasi laporan praktikum.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        // Query dasar laporan berdasarkan hak akses (Admin melihat semua, Dosen/Asisten melihat miliknya)
        $reportsQuery = Report::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id));

        // 1. KPI Metrik Utama
        $totalReports = (clone $reportsQuery)->count();
        $completedReports = (clone $reportsQuery)->where('status', Report::STATUS_COMPLETED)->count();
        $processingReports = (clone $reportsQuery)->where('status', Report::STATUS_PROCESSING)->count();
        $failedReports = (clone $reportsQuery)->where('status', Report::STATUS_FAILED)->count();

        // Nilai rata-rata laporan yang telah selesai dianalisis
        $evaluationsQuery = Evaluation::query()
            ->when(! $isAdmin, function ($q) use ($user) {
                $q->whereHas('report', fn ($sub) => $sub->where('user_id', $user->id));
            });

        $averageScore = (float) (clone $evaluationsQuery)->avg('final_score') ?: 0;
        $totalUsers = $isAdmin ? User::count() : null;

        // 2. Distribusi Kategori Nilai Rubrik
        $categories = [
            'Sangat Baik' => 0,
            'Baik' => 0,
            'Cukup' => 0,
            'Kurang' => 0,
            'Sangat Kurang' => 0,
        ];

        $categoryCounts = (clone $evaluationsQuery)
            ->select('category', DB::raw('count(*) as total'))
            ->groupBy('category')
            ->pluck('total', 'category')
            ->toArray();

        foreach ($categoryCounts as $cat => $count) {
            if (array_key_exists($cat, $categories)) {
                $categories[$cat] = (int) $count;
            }
        }

        // 3. Data Tren Nilai 6 Bulan Terakhir untuk Chart.js
        $monthlyScores = [];
        $monthlyLabels = [];
        $monthlyCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $monthDate = now()->subMonths($i);
            $monthKey = $monthDate->translatedFormat('M Y');
            $year = $monthDate->year;
            $month = $monthDate->month;

            $monthQuery = (clone $evaluationsQuery)
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month);

            $monthlyLabels[] = $monthKey;
            $monthlyScores[] = round((float) ($monthQuery->avg('final_score') ?: 0), 1);
            $monthlyCounts[] = (clone $reportsQuery)
                ->whereYear('created_at', $year)
                ->whereMonth('created_at', $month)
                ->count();
        }

        // 4. Laporan Praktikum Terbaru
        $recentReports = (clone $reportsQuery)
            ->with(['user', 'evaluation'])
            ->latest()
            ->take(6)
            ->get();

        // 5. Log Aktivitas Terbaru
        $recentActivities = ActivityLog::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id))
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboard.index', [
            'metrics' => [
                'total' => $totalReports,
                'completed' => $completedReports,
                'processing' => $processingReports,
                'failed' => $failedReports,
                'average_score' => round($averageScore, 1),
                'total_users' => $totalUsers,
            ],
            'charts' => [
                'categories' => $categories,
                'monthly' => [
                    'labels' => $monthlyLabels,
                    'scores' => $monthlyScores,
                    'counts' => $monthlyCounts,
                ],
            ],
            'recentReports' => $recentReports,
            'recentActivities' => $recentActivities,
            'isAdmin' => $isAdmin,
        ]);
    }
}
