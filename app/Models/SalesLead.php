<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SalesLead extends Model
{
    protected $fillable = [
        'enquiry_number',
        'source_of_inquiry',
        'client_type',
        'lead_type',
        'client_name',
        'company_name',
        'contact_number',
        'contact_email',
        'city',
        'event_name',
        'requirement_type',
        'quantity',
        'budget',
        'date_of_event',
        'details_remarks',
        'sales_person',
        'sales_coordinator',
        'lead_stage',
        'lead_status',
        'lead_score',
        'order_number',
        'order_value',
        'lost_reason',
        'followup_count',
        'last_followup_at',
        'next_followup_date',
        'is_overdue',
        'created_by',
        'lead_nature',
'budget_range',
'budget_custom',
'sales_coordinator',
'order_number',
'order_value',
'next_followup_date',
'repeat_order_quantity',
'repeat_order_value',
'final_order_value',
    ];

    public function followups()
{
    return $this->hasMany(\App\Models\LeadFollowup::class, 'sales_lead_id')->latest();
}

public function latestFollowup()
{
    return $this->hasOne(\App\Models\LeadFollowup::class, 'sales_lead_id')->latestOfMany();
}
public function getCalculatedFinalOrderValueAttribute()
{
    $base = (float) ($this->order_value ?? 0);
    $repeat = (float) ($this->repeat_order_value ?? 0);

    return $base + $repeat;
}
public function getCurrentStatusAttribute()
{
    $followup = $this->latestFollowup;

    if (!$followup) {
        return 'Unattended';
    }

    $stage = $followup->lead_stage;
    $nextDate = $followup->next_followup_date;

    if (in_array($stage, ['Order Received', 'Order Lost', 'Retail Purchase', 'Double Punched'])) {
        return $stage;
    }

    if (!$nextDate) {
        return 'Unattended';
    }

    $today = now()->toDateString();

    if ($nextDate < $today) {
        return 'Over Due';
    }

    if ($nextDate == $today) {
        return 'Today';
    }

    return 'Up-Coming';
}

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
    public function pipeline()
{
    $stages = config('sales.lead_stages');

    $pipelineData = [];

    foreach ($stages as $stage) {
        $pipelineData[$stage] = SalesLead::where('lead_stage', $stage)
            ->latest()
            ->get();
    }

    return view('sales.pipeline', compact('stages', 'pipelineData'));
}
}
