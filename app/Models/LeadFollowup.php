<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LeadFollowup extends Model
{
    protected $fillable = [
    'sales_lead_id',
    'lead_stage',
    'followup_topic',
    'meeting_mode',
    'lost_reason',
    'order_number',
    'order_value',
    'next_followup_date',
    'current_view_status',
    'remarks',
];
     
    public function lead()
{
    return $this->belongsTo(\App\Models\SalesLead::class, 'sales_lead_id');
}

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}