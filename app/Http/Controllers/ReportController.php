<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Carbon\Carbon;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        $startDate = $request->start_date ?? Carbon::today()->format('Y-m-d');
        $endDate = $request->end_date ?? Carbon::today()->format('Y-m-d');
        
        $visitors = Visitor::whereBetween('visit_time', [$startDate, $endDate . ' 23:59:59'])
                          ->orderBy('visit_time', 'desc')
                          ->get();
        
        $summary = [
            'total' => $visitors->count(),
            'by_institution' => $visitors->groupBy('institution_type')->map->count(),
            'by_date' => $visitors->groupBy(function($item) {
                return $item->visit_time->format('Y-m-d');
            })->map->count()
        ];

        return view('admin.pages.reports', compact('visitors', 'summary', 'startDate', 'endDate'));
    }
}