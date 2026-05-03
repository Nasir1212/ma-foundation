@extends('layouts.admin')
@section('title', 'Job Applications')

@section('content')
<div class="container-fluid py-4">

    <h3 class="mb-4">Job Applications</h3>

    <div class="table-responsive">
        <table class="table table-bordered table-striped align-middle">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Applicant Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Position</th>
                    <th>Resume</th>
                    <th>Applied At</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($applications as $app)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $app->first_name }} {{ $app->last_name }}</td>
                    <td>{{ $app->email }}</td>
                    <td>{{ $app->phone }}</td>
                    <td>{{ $app->job->title ?? 'N/A' }}</td>
                    <td>
                        @if($app->resume)
                        <a href="{{ asset('storage/' . $app->resume) }}" target="_blank" class="btn btn-sm btn-primary">
                            Download
                        </a>
                        @else
                        N/A
                        @endif
                    </td>
                    <td>{{ $app->created_at->format('d M, Y') }}</td>
                    <td>
                        {{-- <a href="{{ route('admin.applications.show', $app->id) }}" class="btn btn-sm btn-info">View</a> --}}
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="text-center">No applications found.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

</div>
@endsection
