<?php

namespace App\Http\Controllers\Admins;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use App\Models\Temuan;
use App\Models\Patrol;

class AdminDashboardController extends Controller
{
    public function index(Request $request)
    {
        if (!Session::has('login_id')) {
            return redirect()->route('login')->withErrors(['unauthorized' => 'Silakan login terlebih dahulu.']);
        }

        $selectedMonth = $request->input('month', date('Y-m'));
        $parts = explode('-', $selectedMonth);
        $year = $parts[0] ?? date('Y');
        $monthNum = $parts[1] ?? date('m');

        $patrolIds = Patrol::whereYear('Time_Patrol', $year)
            ->whereMonth('Time_Patrol', $monthNum)
            ->pluck('Id_Patrol');

        $totalPatrol = $patrolIds->count();

        $temuans = Temuan::whereIn('Id_Patrol', $patrolIds)->get();
        $groupedTemuans = $temuans->groupBy(function ($item) {
            return $item->group_id ? 'g_' . $item->group_id : 's_' . $item->Id_Temuan;
        });

        $totalTemuan = $groupedTemuans->count();
        $totalPenanganan = $groupedTemuans->filter(function ($group) {
            return $group->first()->Status_Temuan === 'Done';
        })->count();
        $totalPending = max(0, $totalTemuan - $totalPenanganan);
        $persentaseSelesai = $totalTemuan > 0 ? round(($totalPenanganan / $totalTemuan) * 100) : 0;

        // 2. Tren 6 bulan terakhir (berakhir di bulan aktif)
        $trendLabels = [];
        $trendTemuan = [];
        $trendPenanganan = [];
        $baseDate = Carbon::createFromFormat('Y-m', $selectedMonth)->startOfMonth();

        for ($i = 5; $i >= 0; $i--) {
            $mDate = $baseDate->copy()->subMonths($i);
            $trendLabels[] = $mDate->translatedFormat('M Y');

            $mPatrolIds = Patrol::whereYear('Time_Patrol', $mDate->year)
                ->whereMonth('Time_Patrol', $mDate->month)
                ->pluck('Id_Patrol');

            $mGrouped = Temuan::whereIn('Id_Patrol', $mPatrolIds)->get()->groupBy(function ($item) {
                return $item->group_id ? 'g_' . $item->group_id : 's_' . $item->Id_Temuan;
            });

            $trendTemuan[] = $mGrouped->count();
            $trendPenanganan[] = $mGrouped->filter(fn($g) => $g->first()->Status_Temuan === 'Done')->count();
        }

        // 3. Top 5 Penemu & Top 5 PIC Proses pada bulan aktif
        $topPenemuRaw = Temuan::whereIn('Id_Patrol', $patrolIds)
            ->whereNotNull('nik_penemu')
            ->where('nik_penemu', '!=', '')
            ->select('nik_penemu', DB::raw('COUNT(*) as total'))
            ->groupBy('nik_penemu')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $topPicRaw = Temuan::whereIn('Id_Patrol', $patrolIds)
            ->whereNotNull('pic_proses_nik')
            ->where('pic_proses_nik', '!=', '')
            ->select('pic_proses_nik', DB::raw('COUNT(*) as total'))
            ->groupBy('pic_proses_nik')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $allNiks = $topPenemuRaw->pluck('nik_penemu')
            ->merge($topPicRaw->pluck('pic_proses_nik'))
            ->unique()
            ->values();

        $empNames = $allNiks->isNotEmpty()
            ? DB::connection('rifa')->table('employees')->whereIn('nik', $allNiks)->pluck('nama', 'nik')
            : collect();

        $topPenemuLabels = $topPenemuRaw->map(fn($r) => $empNames[$r->nik_penemu] ?? $r->nik_penemu)->values();
        $topPenemuData = $topPenemuRaw->pluck('total')->values();

        $topPicLabels = $topPicRaw->map(fn($r) => $empNames[$r->pic_proses_nik] ?? $r->pic_proses_nik)->values();
        $topPicData = $topPicRaw->pluck('total')->values();

        return view('admins.dashboards.index', compact(
            'selectedMonth',
            'totalPatrol',
            'totalTemuan',
            'totalPenanganan',
            'totalPending',
            'persentaseSelesai',
            'trendLabels',
            'trendTemuan',
            'trendPenanganan',
            'topPenemuLabels',
            'topPenemuData',
            'topPicLabels',
            'topPicData'
        ));
    }
}
