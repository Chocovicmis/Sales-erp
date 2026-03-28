@extends('layouts.app')

@section('title', 'Lead Details')

@section('content')
<style>
    .page-card {
        background: #fff;
        border-radius: 20px;
        padding: 22px;
        box-shadow: 0 6px 20px rgba(15, 23, 42, 0.06);
        margin-bottom: 22px;
    }

    .section-title {
        font-size: 18px;
        font-weight: 700;
        margin-bottom: 18px;
        color: #0f172a;
    }

    .detail-label {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 3px;
    }

    .detail-value {
        font-size: 16px;
        font-weight: 600;
        color: #0f172a;
        margin-bottom: 14px;
    }

    .status-badge {
        display: inline-block;
        padding: 6px 12px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
        background: #e2e8f0;
        color: #0f172a;
    }
</style>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="row g-4">
    <div class="col-lg-6">
        <div class="page-card h-100">
            <div class="section-title">Lead Information</div>

            <div class="row">
                <div class="col-md-6">
                    <div class="detail-label">Source of Inquiry</div>
                    <div class="detail-value">{{ $lead->source_of_inquiry ?: '-' }}</div>

                    <div class="detail-label">Client Name</div>
                    <div class="detail-value">{{ $lead->client_name ?: '-' }}</div>

                    <div class="detail-label">Company Name</div>
                    <div class="detail-value">{{ $lead->company_name ?: '-' }}</div>

                    <div class="detail-label">Contact Number</div>
                    <div class="detail-value">{{ $lead->contact_number ?: '-' }}</div>

                    <div class="detail-label">City</div>
                    <div class="detail-value">{{ $lead->city ?: '-' }}</div>

                    <div class="detail-label">Event</div>
                    <div class="detail-value">{{ $lead->event_name ?: '-' }}</div>
                </div>

                <div class="col-md-6">
                    <div class="detail-label">Sales Person</div>
                    <div class="detail-value">{{ $lead->sales_person ?: '-' }}</div>

                    <div class="detail-label">Sales Coordinator</div>
                    <div class="detail-value">{{ $lead->sales_coordinator ?: '-' }}</div>

                    <div class="detail-label">Quantity</div>
                    <div class="detail-value">{{ $lead->quantity ?: '-' }}</div>

                    <div class="detail-label">Budget Range</div>
                    <div class="detail-value">{{ $lead->budget_range ?: '-' }}</div>

                    <div class="detail-label">Date of Event</div>
                    <div class="detail-value">{{ $lead->date_of_event ?: '-' }}</div>

                    <div class="detail-label">Lead Status</div>
                    <div class="detail-value">
                        <span class="status-badge">{{ $lead->lead_status ?: 'Open' }}</span>
                    </div>
                </div>

                <div class="col-12">
                    <div class="detail-label">Details / Remarks</div>
                    <div class="detail-value">{{ $lead->details_remarks ?: '-' }}</div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-6">
        <div class="page-card h-100">
            <div class="section-title">Add Follow-up</div>

            <form method="POST" action="{{ route('sales.followups.store', $lead->id) }}">
                @csrf

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Lead Stage</label>
                        <select name="lead_stage" id="lead_stage" class="form-select" required>
                            <option value="">Select Stage</option>
                            <option value="Qualify the Lead">Qualify the Lead</option>
                            <option value="Request for Meeting">Request for Meeting</option>
                            <option value="Escalate to SC">Escalate to SC</option>
                            <option value="Meeting Scheduled">Meeting Scheduled</option>
                            <option value="Meeting Happened">Meeting Happened</option>
                            <option value="Requirement Generation">Requirement Generation</option>
                            <option value="Draft Proposal/Quotation">Draft Proposal/Quotation</option>
                            <option value="Follow-up for Proposal/Quotation">Follow-up for Proposal/Quotation</option>
                            <option value="Requirement is on hold for now">Requirement is on hold for now</option>
                            <option value="Function post pone">Function post pone</option>
                            <option value="Sample Request (Box/Eatables)">Sample Request (Box/Eatables)</option>
                            <option value="Sample dispatched">Sample dispatched</option>
                            <option value="Sample Reached">Sample Reached</option>
                            <option value="New Sample Development (Box/Eatable)">New Sample Development (Box/Eatable)</option>
                            <option value="Order Received">Order Received</option>
                            <option value="Retail Purchase">Retail Purchase</option>
                            <option value="Order Lost">Order Lost</option>
                            <option value="Double Punched">Double Punched</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Follow-up Topic Name</label>
                        <input type="text" name="followup_topic" class="form-control">
                    </div>

                    <div class="col-md-6 d-none" id="meeting_mode_wrap">
                        <label class="form-label">Meeting Type</label>
                        <select name="meeting_mode" class="form-select">
                            <option value="">Select Meeting Type</option>
                            <option value="Online">Online</option>
                            <option value="Walkin">Walkin</option>
                            <option value="Customer Promises">Customer Promises</option>
                        </select>
                    </div>

                    <div class="col-md-6 d-none" id="lost_reason_wrap">
                        <label class="form-label">Lost Reason</label>
                        <select name="lost_reason" class="form-select">
                            <option value="">Select Lost Reason</option>
                            <option value="Price To High">Price To High</option>
                            <option value="Purchase From Some Where Else">Purchase From Some Where Else</option>
                            <option value="Number Invalid">Number Invalid</option>
                            <option value="Not Interested">Not Interested</option>
                            <option value="Already Planned">Already Planned</option>
                            <option value="Multiple Unanswered Follow-ups">Multiple Unanswered Follow-ups</option>
                            <option value="Multiple Unanswered Follow-ups (lead lost)">Multiple Unanswered Follow-ups (lead lost)</option>
                            <option value="Duplicate entry (lead lost)">Duplicate entry (lead lost)</option>
                            <option value="Not Interested (lead lost)">Not Interested (lead lost)</option>
                            <option value="Number Invalid (lead lost)">Number Invalid (lead lost)</option>
                            <option value="Price too high (lead lost)">Price too high (lead lost)</option>
                            <option value="Purchased from somewhere else (lead lost)">Purchased from somewhere else (lead lost)</option>
                        </select>
                    </div>

                    <div class="col-md-6 d-none" id="order_number_wrap">
                        <label class="form-label">Order Number</label>
                        <input type="text" name="order_number" class="form-control">
                    </div>

                    <div class="col-md-6 d-none" id="order_value_wrap">
                        <label class="form-label">Order Value</label>
                        <input type="number" step="0.01" name="order_value" class="form-control">
                    </div>

                    <div class="col-md-6" id="next_followup_wrap">
                        <label class="form-label">Next Followup Date</label>
                        <input type="date" name="next_followup_date" class="form-control">
                    </div>

                    <div class="col-12">
                        <label class="form-label">Remarks</label>
                        <textarea name="remarks" class="form-control" rows="4"></textarea>
                    </div>

                    <div class="col-12 text-end">
                        <button type="submit" class="btn btn-primary">Save Follow-up</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="page-card">
    <div class="section-title">Follow-up History</div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Lead Stage</th>
                    <th>Follow-up Topic</th>
                    <th>Meeting Type</th>
                    <th>Next Followup</th>
                    <th>View Status</th>
                    <th>Order No</th>
                    <th>Order Value</th>
                    <th>Lost Reason</th>
                    <th>Remarks</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lead->followups as $index => $followup)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $followup->lead_stage ?: '-' }}</td>
                        <td>{{ $followup->followup_topic ?: '-' }}</td>
                        <td>{{ $followup->meeting_mode ?: '-' }}</td>
                        <td>{{ $followup->next_followup_date ?: '-' }}</td>
                        <td>{{ $followup->current_view_status ?: '-' }}</td>
                        <td>{{ $followup->order_number ?: '-' }}</td>
                        <td>{{ $followup->order_value ?: '-' }}</td>
                        <td>{{ $followup->lost_reason ?: '-' }}</td>
                        <td>{{ $followup->remarks ?: '-' }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="10" class="text-center">No follow-ups added yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const leadStageEl = document.getElementById('lead_stage');
    const meetingModeWrap = document.getElementById('meeting_mode_wrap');
    const lostReasonWrap = document.getElementById('lost_reason_wrap');
    const orderNumberWrap = document.getElementById('order_number_wrap');
    const orderValueWrap = document.getElementById('order_value_wrap');
    const nextFollowupWrap = document.getElementById('next_followup_wrap');

    function updateFollowupVisibility() {
        const value = leadStageEl.value;

        meetingModeWrap.classList.add('d-none');
        lostReasonWrap.classList.add('d-none');
        orderNumberWrap.classList.add('d-none');
        orderValueWrap.classList.add('d-none');
        nextFollowupWrap.classList.remove('d-none');

        if (value === 'Meeting Scheduled') {
            meetingModeWrap.classList.remove('d-none');
        }

        if (value === 'Order Lost') {
            lostReasonWrap.classList.remove('d-none');
            nextFollowupWrap.classList.add('d-none');
        }

        if (value === 'Order Received' || value === 'Retail Purchase') {
            orderNumberWrap.classList.remove('d-none');
            orderValueWrap.classList.remove('d-none');
            nextFollowupWrap.classList.add('d-none');
        }

        if (value === 'Double Punched') {
            nextFollowupWrap.classList.add('d-none');
        }
    }

    leadStageEl.addEventListener('change', updateFollowupVisibility);
    updateFollowupVisibility();
</script>
@endsection