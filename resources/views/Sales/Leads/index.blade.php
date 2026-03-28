@extends('layouts.app')

@section('title', 'Sales Leads')

@section('content')
<div class="page-card">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">All Leads</h5>
        <a href="{{ route('sales.leads.create') }}" class="btn btn-primary">+ Add Lead</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Client</th>
                    <th>Source</th>
                    <th>City</th>
                    <th>Sales Person</th>
                    <th>Lead Status</th>
                    <th>Current Status</th>
                    <th>Next Followup</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($leads as $lead)
                    <tr>
                        <td>{{ $lead->id }}</td>
                        <td>{{ $lead->client_name ?: '-' }}</td>
                        <td>{{ $lead->source_of_inquiry ?: '-' }}</td>
                        <td>{{ $lead->city ?: '-' }}</td>
                        <td>{{ $lead->sales_person ?: '-' }}</td>
                        <td>{{ $lead->lead_status ?: '-' }}</td>

                        <td>
                            @php
                                $status = $lead->current_status;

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

                        <td>{{ $lead->latestFollowup->next_followup_date ?? '-' }}</td>

                        <td>
                            <a href="{{ route('sales.leads.show', $lead->id) }}" class="btn btn-sm btn-dark">Open</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">No leads found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $leads->links() }}
    </div>
</div>
@endsection