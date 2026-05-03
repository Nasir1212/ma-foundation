@extends('layouts.admin')
@section('title', 'Application Detail')

@section('content')
<div class="container-fluid py-4">
    <h3>Application Detail</h3>
    <div class="card shadow-sm p-3">
        <p><strong>Name:</strong> {{ $application->first_name }} {{ $application->last_name }}</p>
        <p><strong>Email:</strong> {{ $application->email }}</p>
        <p><strong>Phone:</strong> {{ $application->phone }}</p>
        <p><strong>Position:</strong> {{ $application->job->title ?? 'N/A' }}</p>
        <p><strong>Cover Letter:</strong> {{ $application->cover_letter ?? 'N/A' }}</p>
        <p><strong>Resume:</strong> 
            @if($application->resume)
            <a href="{{ asset('storage/' . $application->resume) }}" target="_blank">Download</a>
            @else
            N/A
            @endif
        </p>
        <p><strong>Applied At:</strong> {{ $application->created_at->format('d M, Y H:i') }}</p>
    </div>
</div>
@endsection
