@extends('layouts.admin')
@section('title', 'Volunteer Details - M&A Foundation')
@section('page-title', 'Volunteer Details')

@section('content')
<h4>Volunteer Details</h4>

<ul class="list-group mb-3">
  <li class="list-group-item"><strong>Name:</strong> {{ $volunteer->first_name }} {{ $volunteer->last_name }}</li>
  <li class="list-group-item"><strong>Phone:</strong> {{ $volunteer->phone }}</li>
  <li class="list-group-item"><strong>Email:</strong> {{ $volunteer->email }}</li>
  <li class="list-group-item"><strong>Roles:</strong> 
    {{-- {{ implode(', ', $volunteer->roles ?? []) }} --}}
</li>
  <li class="list-group-item"><strong>Notes:</strong> {{ $volunteer->notes }}</li>
</ul>

<form method="POST" action="{{ route('admin.volunteers.status',$volunteer->id) }}">
  @csrf

  <select name="status" class="form-select mb-2">
    <option value="pending"   {{ $volunteer->status=='pending'?'selected':'' }}>Pending</option>
    <option value="approved"  {{ $volunteer->status=='approved'?'selected':'' }}>Approved</option>
    <option value="rejected"  {{ $volunteer->status=='rejected'?'selected':'' }}>Rejected</option>
  </select>

  <button class="btn btn-success">Update Status</button>
</form>
@endsection
