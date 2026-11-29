<?php

namespace App\Http\Controllers\Internal;

use App\Http\Controllers\Controller;
use App\Models\Visit;
use App\Models\Staff;
use App\Models\VisitCategory;
use App\Models\Visitor;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        // Statistik cards
        $totalVisitorsToday = Visit::whereDate('check_in_at', $today)->count();
        $activeVisitors = Visit::checkedIn()->count();
        $completedVisitsToday = Visit::whereDate('check_in_at', $today)
            ->where('status', 'checked_out')->count();
        $totalVisitsThisMonth = Visit::whereDate('check_in_at', '>=', $monthStart)->count();

        // Average visit duration (completed visits this month)
        $avgDuration = Visit::whereDate('check_in_at', '>=', $monthStart)
            ->where('status', 'checked_out')
            ->whereNotNull('duration_minutes')
            ->avg('duration_minutes');

        // Daily visitor chart (last 7 days)
        $dailyChart = Visit::whereDate('check_in_at', '>=', Carbon::now()->subDays(6))
            ->select(DB::raw('DATE(check_in_at) as date'), DB::raw('count(*) as total'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Monthly visitor chart (last 12 months)
        $monthlyChart = Visit::whereNotNull('check_in_at')
            ->where('check_in_at', '>=', Carbon::now()->subMonths(11))
            ->get(['check_in_at'])
            ->groupBy(fn (Visit $visit) => $visit->check_in_at->format('Y-m'))
            ->map(fn ($visits, $month) => (object) ['month' => $month, 'total' => $visits->count()])
            ->sortBy('month')
            ->values();

        // Visit category distribution
        $categoryDistribution = Visit::join('visit_categories', 'visits.visit_category_id', '=', 'visit_categories.id')
            ->select('visit_categories.name as category', DB::raw('count(*) as total'))
            ->groupBy('visit_categories.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Most frequently visited staff
        $topStaff = Visit::join('staffs', 'visits.staff_id', '=', 'staffs.id')
            ->select('staffs.name as staff', DB::raw('count(*) as total'))
            ->groupBy('staffs.id', 'staffs.name')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        // Live visitor monitoring (currently checked in)
        $liveVisitors = Visit::checkedIn()
            ->with(['visitor', 'staff', 'category'])
            ->orderByDesc('check_in_at')
            ->limit(10)
            ->get();

        return view('internal.dashboard', compact(
            'totalVisitorsToday',
            'activeVisitors',
            'completedVisitsToday',
            'totalVisitsThisMonth',
            'avgDuration',
            'dailyChart',
            'monthlyChart',
            'categoryDistribution',
            'topStaff',
            'liveVisitors'
        ));
    }
}
