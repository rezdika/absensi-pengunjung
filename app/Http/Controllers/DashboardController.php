<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $todayCount = Visitor::getTodayCount();
        $totalCount = Visitor::count();
        $todayVisitors = Visitor::getTodayVisitors()->take(5);
        
        // Data chart per jam
        $hourlyData = [];
        for ($i = 8; $i <= 17; $i++) {
            $count = Visitor::whereDate('visit_time', Carbon::today())
                           ->whereRaw('HOUR(visit_time) = ?', [$i])
                           ->count();
            $hourlyData[] = ['hour' => $i . ':00', 'count' => $count];
        }

        return view('admin.pages.dashboard', compact('todayCount', 'totalCount', 'todayVisitors', 'hourlyData'));
    }
}