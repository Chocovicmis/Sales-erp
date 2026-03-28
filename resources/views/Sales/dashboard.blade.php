@extends('layouts.app')

@section('title', 'Sales Dashboard')

@section('content')
<div class="row g-4">
    <div class="col-md-4">
        <div class="page-card">
            <h6>Total Leads</h6>
            <h2>{{ $totalLeads }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>New Leads</h6>
            <h2>{{ $newLeads }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Today Follow Ups</h6>
            <h2>{{ $todayFollowups }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Overdue Leads</h6>
            <h2>{{ $overdueLeads }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Closed Won</h6>
            <h2>{{ $wonLeads }}</h2>
        </div>
    </div>
    <div class="col-md-4">
        <div class="page-card">
            <h6>Closed Lost</h6>
            <h2>{{ $lostLeads }}</h2>
        </div>
    </div>
</div>
@endsection