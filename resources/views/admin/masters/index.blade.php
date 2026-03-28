@extends('layouts.app')

@section('title', 'Dropdown Masters')

@section('content')
<style>
    .master-card {
        background: #fff;
        border-radius: 18px;
        padding: 20px;
        border: 1px solid #e5e7eb;
        box-shadow: 0 4px 14px rgba(15, 23, 42, 0.04);
        margin-bottom: 20px;
    }

    .master-chip {
        display: inline-block;
        padding: 8px 14px;
        border-radius: 999px;
        background: #f1f5f9;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        text-decoration: none;
        font-size: 13px;
        font-weight: 700;
        margin: 0 8px 10px 0;
    }

    .master-chip.active {
        background: #2563eb;
        color: #fff;
        border-color: #2563eb;
    }
</style>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="master-card">
    <h5 class="mb-3">Master Categories</h5>

    @foreach($types as $type)
        <a href="{{ route('admin.masters.index', ['type' => $type]) }}"
           class="master-chip {{ $selectedType === $type ? 'active' : '' }}">
            {{ ucwords(str_replace('_', ' ', $type)) }}
        </a>
    @endforeach
</div>

<div class="row g-4">
    <div class="col-lg-4">
        <div class="master-card">
            <h5 class="mb-3">Add New Value</h5>

            <form method="POST" action="{{ route('admin.masters.store') }}">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Type</label>
                    <select name="type" class="form-select">
                        @foreach($types as $type)
                            <option value="{{ $type }}" {{ $selectedType === $type ? 'selected' : '' }}>
                                {{ ucwords(str_replace('_', ' ', $type)) }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Value</label>
                    <input type="text" name="value" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Sort Order</label>
                    <input type="number" name="sort_order" class="form-control" value="0">
                </div>

                <button class="btn btn-primary w-100">Add Value</button>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="master-card">
            <h5 class="mb-3">
                {{ ucwords(str_replace('_', ' ', $selectedType)) }} List
            </h5>

            <div class="table-responsive">
                <table class="table table-bordered align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Value</th>
                            <th>Sort Order</th>
                            <th>Status</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($masters as $master)
                            <tr>
                                <td>{{ $master->id }}</td>
                                <td>{{ $master->value }}</td>
                                <td>{{ $master->sort_order }}</td>
                                <td>{{ $master->is_active ? 'Active' : 'Inactive' }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.masters.destroy', $master->id) }}" onsubmit="return confirm('Delete this value?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No values found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection