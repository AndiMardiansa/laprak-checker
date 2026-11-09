<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HistoryController extends Controller
{
    /**
     * Tampilkan riwayat pemeriksaan laporan praktikum dengan fitur filter, pencarian, dan pagination.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $isAdmin = $user->isAdmin();

        $filters = [
            'search' => $request->query('search'),
            'status' => $request->query('status'),
            'category' => $request->query('category'),
            'date_from' => $request->query('date_from'),
            'date_to' => $request->query('date_to'),
        ];

        // Query dasar berdasarkan role pengguna
        $baseQuery = Report::query()
            ->when(! $isAdmin, fn ($q) => $q->where('user_id', $user->id));

        // Hitung total untuk kartu tab status
        $counts = [
            'all' => (clone $baseQuery)->count(),
            'completed' => (clone $baseQuery)->where('status', Report::STATUS_COMPLETED)->count(),
            'processing' => (clone $baseQuery)->whereIn('status', [Report::STATUS_PENDING, Report::STATUS_PROCESSING])->count(),
            'failed' => (clone $baseQuery)->where('status', Report::STATUS_FAILED)->count(),
        ];

        // Terapkan filter dinamis dari Model Report
        $reports = (clone $baseQuery)
            ->filter($filters)
            ->with(['user', 'evaluation'])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('history.index', [
            'reports' => $reports,
            'filters' => $filters,
            'counts' => $counts,
            'categories' => ['Sangat Baik', 'Baik', 'Cukup', 'Kurang', 'Sangat Kurang'],
            'statuses' => [
                Report::STATUS_COMPLETED => 'Selesai',
                Report::STATUS_PROCESSING => 'Sedang Dianalisis',
                Report::STATUS_PENDING => 'Menunggu Antrean',
                Report::STATUS_FAILED => 'Gagal Dianalisis',
            ],
            'isAdmin' => $isAdmin,
        ]);
    }
}
