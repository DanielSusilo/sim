<?php

namespace App\Http\Controllers;

use App\Models\ActivityLog;
use App\Models\Mahasiswa;
use App\Models\Prodi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalMahasiswa = Mahasiswa::count();
        $totalProdi = Prodi::count();
        $totalUsers = User::count();

        // Mahasiswa per angkatan (sorted ascending by angkatan)
        $angkatanStats = Mahasiswa::query()
            ->select('angkatan', DB::raw('COUNT(*) as total'))
            ->whereNotNull('angkatan')
            ->where('angkatan', '!=', '')
            ->groupBy('angkatan')
            ->orderBy('angkatan')
            ->get();

        $totalAngkatan = $angkatanStats->count();
        $maxAngkatanCount = max(1, (int) $angkatanStats->max('total'));

        // Cumulative growth by angkatan
        $runningTotal = 0;
        $growthStats = $angkatanStats->map(function ($row) use (&$runningTotal) {
            $runningTotal += (int) $row->total;

            return [
                'label' => $row->angkatan,
                'added' => (int) $row->total,
                'cumulative' => $runningTotal,
            ];
        });
        $maxGrowthCount = max(1, $runningTotal);

        // Distribusi mahasiswa per program studi
        $prodiStats = Prodi::query()
            ->withCount('mahasiswas')
            ->orderByDesc('mahasiswas_count')
            ->get();

        // Fallback if there are mahasiswa with legacy prodi string but no prodi_id
        $unlinkedCount = Mahasiswa::whereNull('prodi_id')->count();

        $recentActivities = ActivityLog::with('user')
            ->latest()
            ->take(6)
            ->get();

        $myMahasiswa = $user->isMahasiswa()
            ? Mahasiswa::with('programStudi')->where('user_id', $user->id)->orWhere('email', $user->email)->first()
            : null;

        return view('dashboard', [
            'user' => $user,
            'totalMahasiswa' => $totalMahasiswa,
            'totalProdi' => $totalProdi,
            'totalUsers' => $totalUsers,
            'totalAngkatan' => $totalAngkatan,
            'angkatanStats' => $angkatanStats,
            'maxAngkatanCount' => $maxAngkatanCount,
            'growthStats' => $growthStats,
            'maxGrowthCount' => $maxGrowthCount,
            'prodiStats' => $prodiStats,
            'unlinkedCount' => $unlinkedCount,
            'recentActivities' => $recentActivities,
            'myMahasiswa' => $myMahasiswa,
            'systemInfo' => [
                'laravel' => app()->version(),
                'php' => PHP_VERSION,
                'database' => config('database.default'),
                'environment' => app()->environment(),
            ],
        ]);
    }
}
