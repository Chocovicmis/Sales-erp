@extends('layouts.app')

@section('title', 'Upload Visiting Card')

@section('content')
<div class="page-card">
    <h5 class="mb-3">Upload Visiting Card Image</h5>
    <p class="text-muted">Upload a clear image of the visiting card to extract details automatically.</p>

    <form action="/upload" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label class="form-label">Select Card Image</label>
            <input type="file" name="card_image" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary">Upload & Extract</button>
    </form>

    @if ($errors->any())
        <div class="alert alert-danger mt-3">
            {{ $errors->first() }}
        </div>
    @endif
</div>
@endsection