<?php

namespace App\Http\Controllers;

use App\Models\SalesLead;
use Illuminate\Support\Facades\DB;

class SalesDashboardController extends Controller
{
    public function index()
    {
        $totalLeads = SalesLead::count();
        $newLeads = SalesLead::where('lead_stage', 'New')->count();
        $wonLeads = SalesLead::where('lead_stage', 'Closed Won')->count();
        $lostLeads = SalesLead::where('lead_stage', 'Closed Lost')->count();
        $overdueLeads = SalesLead::where('is_overdue', true)->count();
        $todayFollowups = SalesLead::whereDate('next_followup_date', today())->count();

        $totalPipelineValue = SalesLead::sum('budget');
        $wonRevenue = SalesLead::where('lead_stage', 'Closed Won')->sum('order_value');

        $sourceData = SalesLead::select('source_of_inquiry', DB::raw('count(*) as total'))
            ->whereNotNull('source_of_inquiry')
            ->groupBy('source_of_inquiry')
            ->orderByDesc('total')
            ->limit(8)
            ->get();

        $stageData = SalesLead::select('lead_stage', DB::raw('count(*) as total'))
            ->whereNotNull('lead_stage')
            ->groupBy('lead_stage')
            ->get();

        $recentLeads = SalesLead::latest()->take(5)->get();

        $overdueLeadList = SalesLead::where('is_overdue', true)
            ->latest()
            ->take(5)
            ->get();

        return view('sales.dashboard', [
            'totalLeads' => $totalLeads,
            'newLeads' => $newLeads,
            'wonLeads' => $wonLeads,
            'lostLeads' => $lostLeads,
            'overdueLeads' => $overdueLeads,
            'todayFollowups' => $todayFollowups,
            'totalPipelineValue' => $totalPipelineValue,
            'wonRevenue' => $wonRevenue,
            'sourceLabels' => $sourceData->pluck('source_of_inquiry'),
            'sourceCounts' => $sourceData->pluck('total'),
            'stageLabels' => $stageData->pluck('lead_stage'),
            'stageCounts' => $stageData->pluck('total'),
            'recentLeads' => $recentLeads,
            'overdueLeadList' => $overdueLeadList,
        ]);
    }
}