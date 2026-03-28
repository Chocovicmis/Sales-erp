@extends('layouts.app')

@section('title', 'All Follow Ups')

@section('content')
<div class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Follow Ups</h5>
    </div>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Lead</th>
                    <th>Company</th>
                    <th>Topic</th>
                    <th>Next Date</th>
                    <th>Status</th>
                    <th>Sales Person</th>
                    <th>View Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($followups as $followup)
                    <tr>
                        <td>
    @php
        $status = $followup->current_view_status ?: 'Unattended';

        $badgeClass = match($status) {
            'Order Received' => 'bg-success',
            'Order Lost' => 'bg-danger',
            'Retail Purchase' => 'bg-info text-dark',
            'Double Punched' => 'bg-dark',
            'Over Due' => 'bg-warning text-dark',
            'Today' => 'bg-primary',
            'Up-Coming' => 'bg-secondary',
            default => 'bg-light text-dark',
        };
    @endphp

    <span class="badge {{ $badgeClass }}">{{ $status }}</span>
</td>
                        <td>{{ $followup->lead->client_name ?? '' }}</td>
                        <td>{{ $followup->lead->company_name ?? '' }}</td>
                        <td>{{ $followup->followup_topic }}</td>
                        <td>{{ $followup->next_followup_date }}</td>
                        <td>{{ $followup->status }}</td>
                        <td>{{ $followup->sales_person }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No follow-ups found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $followups->links() }}
    </div>
</div>
@endsection