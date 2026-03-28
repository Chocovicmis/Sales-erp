<?php

namespace App\Http\Controllers;

use App\Models\Master;
use App\Models\SalesLead;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class SalesLeadController extends Controller
{
    
     public function index(Request $request)
    {
        $leads = \App\Models\SalesLead::with('latestFollowup')->latest()->paginate(10);

    return view('sales.leads.index', compact('leads'));
        $query = SalesLead::query();

        if ($request->filled('source_of_inquiry')) {
            $query->where('source_of_inquiry', $request->source_of_inquiry);
        }

        if ($request->filled('lead_stage')) {
            $query->where('lead_stage', $request->lead_stage);
        }

        if ($request->filled('lead_status')) {
            $query->where('lead_status', $request->lead_status);
        }

        if ($request->filled('sales_person')) {
            $query->where('sales_person', $request->sales_person);
        }

        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('enquiry_number', 'like', "%{$search}%")
                    ->orWhere('client_name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%")
                    ->orWhere('contact_number', 'like', "%{$search}%")
                    ->orWhere('contact_email', 'like', "%{$search}%");
            });
        }

        $leads = $query->latest()->paginate(10)->withQueryString();

        return view('sales.leads.index', [
            'leads' => $leads,
            'sources' => Master::where('type', 'source')->pluck('value'),
            'leadStages' => Master::where('type', 'lead_stage')->pluck('value'),
            'leadStatuses' => Master::where('type', 'lead_status')->pluck('value'),
            'salesPeople' => Master::where('type', 'sales_person')->pluck('value'),
        ]);
    }

    public function create()
{
    $sourceNatureMap = [
        'Walkin_ Ludhiana' => 'Incoming',
        'Walkin_ Chandigarh' => 'Incoming',
        'Instagram' => 'Incoming',
        'Refrence_Telephonic' => 'Incoming',
        'Refrence_DM' => 'Incoming',

        'Real Estate' => 'Outgoing',
        'Gift Expo 2025' => 'Outgoing',
        'Direct Corporate' => 'Outgoing',
        'Reseller' => 'Outgoing',
        'SCOT' => 'Outgoing',
        'Connect Call' => 'Outgoing',
        'Meta Ads' => 'Outgoing',
        'Refrence Model' => 'Outgoing',
        'Corporate outgoing' => 'Outgoing',
        'Christmas Campaign' => 'Outgoing',
        'Lohri Campaign' => 'Outgoing',
        'Wedding Campaign' => 'Outgoing',
        'Lohri Connect Call' => 'Outgoing',
        'Baby Hampers Campaign' => 'Outgoing',
        'Holi Campaign' => 'Outgoing',
        'Drip Marketing' => 'Outgoing',
        'Campaign' => 'Outgoing',
    ];

    

    $leadStatuses = [
        'Followup Required',
        'Order Received',
        'Order Lost',
        'Retail Purchase',
        'Unattended',
        'Double Punched',
    ];
$budgetRanges = [
    '0 to 30000',
    '30001 to 60000',
    '60001 to 100000',
    '100001 to 300000',
    'More than 300000',
    'Other',
];

return view('sales.leads.create', [
    'sources' => \App\Models\Master::where('type', 'source')->pluck('value'),
    'events' => \App\Models\Master::where('type', 'event')->pluck('value'),
    'requirementTypes' => \App\Models\Master::where('type', 'requirement_type')->pluck('value'),
    'salesPersons' => \App\Models\Master::where('type', 'sales_person')->pluck('value'),
    'clientTypes' => \App\Models\Master::where('type', 'client_type')->pluck('value'),
    'salesCoordinators' => \App\Models\Master::where('type', 'sales_coordinator')->pluck('value'),
    'sourceNatureMap' => $sourceNatureMap,
    'budgetRanges' => $budgetRanges,
    'leadStatuses' => $leadStatuses,
]);
}

    public function store(Request $request)
    {
        $data = $request->validate([
    'source_of_inquiry' => 'nullable|string|max:255',
    'lead_nature' => 'nullable|string|max:255',
    'client_type' => 'nullable|string|max:255',
    'client_name' => 'nullable|string|max:255',
    'company_name' => 'nullable|string|max:255',
    'contact_number' => 'nullable|string|max:255',
    'contact_email' => 'nullable|email|max:255',
    'city' => 'nullable|string|max:255',
    'event_name' => 'nullable|string|max:255',
    'requirement_type' => 'nullable|string|max:255',
    'quantity' => 'nullable|integer',
    'budget_range' => 'nullable|string|max:255',
    'budget_custom' => 'nullable|numeric',
    'date_of_event' => 'nullable|date',
    'details_remarks' => 'nullable|string',
    'sales_person' => 'nullable|string|max:255',
    'sales_coordinator' => 'nullable|string|max:255',
    'lead_status' => 'nullable|string|max:255',
    'order_number' => 'nullable|string|max:255',
    'order_value' => 'nullable|numeric',
    'next_followup_date' => 'nullable|date',
]);

        $data['enquiry_number'] = 'ENQ-' . strtoupper(Str::random(8));
        $data['created_by'] = auth()->id();

        SalesLead::create($data);

        return redirect()->route('sales.leads.index')->with('success', 'Lead created successfully.');
    }

    public function show(SalesLead $lead)
    {
        $lead->load('followups');
        return view('sales.leads.show', compact('lead'));
    }

    public function pipeline()
    {
        $stages = Master::where('type', 'lead_stage')
            ->orderBy('sort_order')
            ->pluck('value');

        $pipelineData = [];

        foreach ($stages as $stage) {
            $pipelineData[$stage] = SalesLead::where('lead_stage', $stage)
                ->latest()
                ->get();
        }

        return view('sales.pipeline', compact('stages', 'pipelineData'));
    }
}