@extends('layouts.app')

@section('title', 'Sales Pipeline')

@section('content')
<style>
    .pipeline-wrapper {
        overflow-x: auto;
        padding-bottom: 10px;
    }

    .pipeline-board {
        display: flex;
        gap: 18px;
        min-width: 1600px;
        align-items: flex-start;
    }

    .pipeline-column {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 18px;
        width: 320px;
        min-width: 320px;
        padding: 14px;
    }

    .pipeline-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 14px;
        padding-bottom: 10px;
        border-bottom: 1px solid #e2e8f0;
    }

    .pipeline-title {
        font-size: 15px;
        font-weight: 800;
        color: #0f172a;
    }

    .pipeline-count {
        background: #e2e8f0;
        color: #0f172a;
        font-size: 12px;
        font-weight: 700;
        padding: 5px 10px;
        border-radius: 999px;
    }

    .lead-pipeline-card {
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        padding: 14px;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 12px;
    }

    .lead-card-name {
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 3px;
    }

    .lead-card-company {
        font-size: 13px;
        color: #64748b;
        margin-bottom: 10px;
    }

    .lead-card-meta {
        font-size: 12px;
        color: #475569;
        margin-bottom: 6px;
    }

    .lead-card-badge {
        display: inline-block;
        padding: 5px 9px;
        border-radius: 999px;
        font-size: 11px;
        font-weight: 700;
        margin-top: 6px;
    }

    .badge-overdue {
        background: #fee2e2;
        color: #dc2626;
    }

    .badge-normal {
        background: #dbeafe;
        color: #1d4ed8;
    }

    .pipeline-empty {
        text-align: center;
        color: #94a3b8;
        font-size: 13px;
        padding: 20px 10px;
    }

    .stage-New { border-top: 4px solid #3b82f6; }
    .stage-Qualified { border-top: 4px solid #6366f1; }
    .stage-Meeting-Scheduled { border-top: 4px solid #a855f7; }
    .stage-Follow-Up { border-top: 4px solid #f97316; }
    .stage-Proposal { border-top: 4px solid #06b6d4; }
    .stage-Negotiation { border-top: 4px solid #eab308; }
    .stage-Closed-Won { border-top: 4px solid #22c55e; }
    .stage-Closed-Lost { border-top: 4px solid #ef4444; }
</style>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h5 class="mb-0">Pipeline Board</h5>
    <a href="{{ route('sales.leads.create') }}" class="btn btn-primary">+ Add Lead</a>
</div>

<div class="pipeline-wrapper">
    <div class="pipeline-board">
        @foreach($stages as $stage)
            <div class="pipeline-column">
                <div class="pipeline-header">
                    <div class="pipeline-title">{{ $stage }}</div>
                    <div class="pipeline-count">{{ $pipelineData[$stage]->count() }}</div>
                </div>

                @forelse($pipelineData[$stage] as $lead)
                    <div class="lead-pipeline-card stage-{{ str_replace(' ', '-', $stage) }}">
                        <div class="lead-card-name">
                            {{ $lead->client_name ?: 'No Client Name' }}
                        </div>

                        <div class="lead-card-company">
                            {{ $lead->company_name ?: 'No Company Name' }}
                        </div>

                        <div class="lead-card-meta">
                            <strong>Enquiry:</strong> {{ $lead->enquiry_number }}
                        </div>

                        <div class="lead-card-meta">
                            <strong>Source:</strong> {{ $lead->source_of_inquiry ?: '-' }}
                        </div>

                        <div class="lead-card-meta">
                            <strong>Sales:</strong> {{ $lead->sales_person ?: '-' }}
                        </div>

                        <div class="lead-card-meta">
                            <strong>Next Follow Up:</strong> {{ $lead->next_followup_date ?: '-' }}
                        </div>

                        <div class="lead-card-meta">
                            <strong>Budget:</strong> {{ $lead->budget ?: '-' }}
                        </div>

                        @if($lead->is_overdue)
                            <span class="lead-card-badge badge-overdue">Overdue</span>
                        @else
                            <span class="lead-card-badge badge-normal">{{ $lead->lead_status }}</span>
                        @endif

                        <div class="mt-3">
                            <a href="{{ route('sales.leads.show', $lead->id) }}" class="btn btn-sm btn-dark w-100">
                                View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="pipeline-empty">
                        No leads in this stage
                    </div>
                @endforelse
            </div>
        @endforeach
    </div>
</div>
@endsection