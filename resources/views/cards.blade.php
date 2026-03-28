@extends('layouts.app')

@section('title', 'Saved Visiting Cards')

@section('content')
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<div class="page-card">
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Company</th>
                    <th>Person</th>
                    <th>Contact</th>
                    <th>Email</th>
                    <th>Website</th>
                    <th>Category</th>
                </tr>
            </thead>
            <tbody>
                @forelse($cards as $card)
                    <tr>
                        <td><img src="/storage/{{ $card->card_image }}" width="90" class="rounded border"></td>
                        <td>{{ $card->company_name }}</td>
                        <td>{{ $card->person_name }}</td>
                        <td>{{ $card->contact1 }}<br>{{ $card->contact2 }}</td>
                        <td>{{ $card->email }}</td>
                        <td>{{ $card->website }}</td>
                        <td>
                            @if($card->category)
                                @foreach(explode(',', $card->category) as $cat)
                                    <span class="badge-custom">{{ $cat }}</span>
                                @endforeach
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center">No cards found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection