<?php

namespace App\Http\Controllers;

use App\Models\LeadFollowup;
use App\Models\SalesLead;
use Illuminate\Http\Request;

class LeadFollowupController extends Controller
{
    public function index()
    {
        $followups = LeadFollowup::with('lead')->latest()->paginate(10);

        return view('sales.followups.index', compact('followups'));
    }

    public function store(Request $request, SalesLead $lead)
    {
        $data = $request->validate([
            'lead_stage' => 'required|string|max:255',
            'followup_topic' => 'nullable|string|max:255',
            'meeting_mode' => 'nullable|string|max:255',
            'lost_reason' => 'nullable|string|max:255',
            'order_number' => 'nullable|string|max:255',
            'order_value' => 'nullable|numeric',
            'next_followup_date' => 'nullable|date',
            'remarks' => 'nullable|string',
        ]);

        $data['sales_lead_id'] = $lead->id;
        $data['current_view_status'] = $this->calculateViewStatus(
            $data['lead_stage'],
            $data['next_followup_date'] ?? null
        );

        LeadFollowup::create($data);

        return redirect()->route('sales.leads.show', $lead->id)
            ->with('success', 'Follow-up added successfully.');
    }

    private function calculateViewStatus($leadStage, $nextFollowupDate = null)
    {
        if (in_array($leadStage, ['Order Received', 'Order Lost', 'Retail Purchase', 'Double Punched'])) {
            return $leadStage;
        }

        if (!$nextFollowupDate) {
            return 'Unattended';
        }

        $today = now()->toDateString();

        if ($nextFollowupDate < $today) {
            return 'Over Due';
        }

        if ($nextFollowupDate == $today) {
            return 'Today';
        }

        return 'Up-Coming';
    }
}