@extends('layouts.app')

@section('content')

<h2>Upload Visiting Card</h2>

<form action="/upload" method="POST" enctype="multipart/form-data">

@csrf

<input type="file" name="card_image" class="form-control mb-3">

<button class="btn btn-primary">Upload</button>

</form>

@endsection