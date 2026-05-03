@extends('layouts.admin')
@section('title', 'Volunteer Applications - M&A Foundation')
@section('page-title', 'Volunteer Applications')

@section('content')
<h4 class="mb-3">Volunteer Applications</h4>

<table class="table table-bordered table-hover">
  <thead class="table-light">
    <tr>
      <th>#</th>
      <th>Name</th>
      <th>Phone</th>
      <th>Email</th>
      <th>Status</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    @foreach($volunteers as $volunteer)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>{{ $volunteer->first_name }} {{ $volunteer->last_name }}</td>
      <td>{{ $volunteer->phone }}</td>
      <td>{{ $volunteer->email }}</td>
      <td>
        <span class="badge 
          @if($volunteer->status=='approved') bg-success
          @elseif($volunteer->status=='rejected') bg-danger
          @else bg-warning text-dark
          @endif">
          {{ ucfirst($volunteer->status) }}
        </span>
      </td>
      <td>
        <a href="{{ route('admin.volunteers.show', $volunteer->id) }}"
           class="btn btn-sm btn-primary">
           View
        </a>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $volunteers->links() }}
@endsection
