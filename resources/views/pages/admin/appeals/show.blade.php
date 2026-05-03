@extends('layouts.admin')
@section('title', 'Appeal Details')

@section('content')
<div class="container-fluid">

    <h1 class="mb-4">Appeal Details</h1>

    <!-- Personal Info -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-success text-white">
            <h5 class="mb-0">Personal Information</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <tbody>
                    <tr>
                        <th>Full Name</th>
                        <td>{{ $appeal->full_name }}</td>
                    </tr>
                    <tr>
                        <th>Guardian Name</th>
                        <td>{{ $appeal->guardian_name }}</td>
                    </tr>
                    <tr>
                        <th>Mobile</th>
                        <td>{{ $appeal->mobile }}</td>
                    </tr>
                    <tr>
                        <th>NID</th>
                        <td>{{ $appeal->nid ?? 'N/A' }}</td>
                    </tr>
                    <tr>
                        <th>Family Members</th>
                        <td>{{ $appeal->family_members }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Location & Disaster Info -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Location & Disaster Information</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0">
                <tbody>
                    <tr>
                        <th>District</th>
                        <td>{{ $appeal->district }}</td>
                    </tr>
                    <tr>
                        <th>Upazila</th>
                        <td>{{ $appeal->upazila }}</td>
                    </tr>
                    <tr>
                        <th>Union</th>
                        <td>{{ $appeal->union }}</td>
                    </tr>
                    <tr>
                        <th>Village</th>
                        <td>{{ $appeal->village }}</td>
                    </tr>
                    <tr>
                        <th>Disaster Type</th>
                        <td>{{ $appeal->disaster_type }}</td>
                    </tr>
                    <tr>
                        <th>Disaster Date</th>
                        <td>
                            {{-- {{ $appeal->disaster_date ? $appeal->disaster_date->format('d M Y') : 'N/A' }} --}}
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Assistance Required -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-warning text-dark">
            <h5 class="mb-0">Assistance Required</h5>
        </div>
        <div class="card-body">
            @if($appeal->assistance && count($appeal->assistance) > 0)
                <ul class="list-group">
                    @foreach($appeal->assistance as $item)
                        <li class="list-group-item">{{ $item }}</li>
                    @endforeach
                </ul>
            @else
                <p>No assistance selected.</p>
            @endif
        </div>
    </div>

    <!-- Situation Description -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-info text-white">
            <h5 class="mb-0">Situation Description</h5>
        </div>
        <div class="card-body">
            <p>{{ $appeal->description }}</p>
        </div>
    </div>

    <!-- Uploaded Images -->
    <div class="card mb-4 shadow-sm">
        <div class="card-header bg-dark text-white">
            <h5 class="mb-0">Uploaded Images</h5>
        </div>
        <div class="card-body">
            @if($appeal->images && count($appeal->images) > 0)
                <div class="d-flex flex-wrap">
                    @foreach($appeal->images as $img)
                        <div class="m-2 border p-1 rounded" style="width:150px; height:150px; overflow:hidden;">
                            <img src="{{ asset('storage/'.$img) }}" alt="Appeal Image" class="img-fluid h-100 w-100" style="object-fit:cover;">
                        </div>
                    @endforeach
                </div>
            @else
                <p>No images uploaded.</p>
            @endif
        </div>
    </div>

    <a href="{{ route('admin.appeals.index') }}" class="btn btn-secondary mb-5">Back to List</a>
</div>
@endsection
