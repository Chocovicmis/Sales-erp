@extends('layouts.app')

@section('title', 'Verify Visiting Card Details')

@section('content')
    <div class="row">
        <div class="col-md-4 mb-4">
            <h5 class="mb-3">Uploaded Card</h5>
            <img src="/storage/{{ $image }}" class="img-fluid card-preview">
        </div>

        <div class="col-md-8">
            <form method="POST" action="/save-card">
                @csrf

                <input type="hidden" name="card_image" value="{{ $image }}">

                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="company_name" class="form-control" value="{{ $company_name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Person Name</label>
                        <input type="text" name="person_name" class="form-control" value="{{ $person_name }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact 1</label>
                        <input type="text" name="contact1" class="form-control" value="{{ $contact1 }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Contact 2</label>
                        <input type="text" name="contact2" class="form-control" value="{{ $contact2 }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Email</label>
                        <input type="text" name="email" class="form-control" value="{{ $email }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Website</label>
                        <input type="text" name="website" class="form-control" value="{{ $website }}">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Address</label>
                        <textarea name="address" class="form-control" rows="3">{{ $address }}</textarea>
                    </div>

                    <div class="col-md-12">
                        <label class="form-label d-block">Category</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Factory"> New Factory</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Product"> New Product</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="New Vendor"> New Vendor</label>
                        <label class="me-3"><input type="checkbox" name="category[]" value="R&D"> R&D</label>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Exhibition Name</label>
                        <input type="text" name="exhibition_name" class="form-control">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Filled By</label>
                        <input type="text" name="filled_by" class="form-control">
                    </div>

                    <div class="col-md-12">
                        <label class="form-label">Other Info</label>
                        <textarea name="other_info" class="form-control" rows="3"></textarea>
                    </div>

                    <div class="col-md-12">
                        <button class="btn btn-success">Save Card</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection