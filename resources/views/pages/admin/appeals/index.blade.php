
@extends('layouts.admin')
@section('title', 'Appeals List')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Emergency Appeals</h1>

    <table class="table table-striped table-bordered">
        <thead>
            <tr>
                <th>#</th>
                <th>Full Name</th>
                <th>Mobile</th>
                <th>District</th>
                <th>Disaster Type</th>
                <th>Submitted At</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php 
            $i = 0;

            @endphp

            @foreach($appeals as $appeal)
            <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $appeal->full_name }}</td>
                <td>{{ $appeal->mobile }}</td>
                <td>{{ $appeal->district }}</td>
                <td>{{ $appeal->disaster_type }}</td>
                <td>{{ $appeal->created_at->format('d M Y') }}</td>
                <td>
                    <a href="{{ route('admin.appeals.show', $appeal->id) }}" class="btn btn-sm btn-primary">
                        View
                    </a>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $appeals->links() }}
</div>
@endsection
