@extends('layouts.admin')
@section('title','Manage Events')

@section('content')
<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-3">
    <h4 class="fw-bold">📅 Events Management</h4>
    <a href="{{ route('admin.events.create') }}" class="btn btn-success">
      ➕ Add New Event
    </a>
  </div>

  @if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
  @endif

  <div class="card shadow-sm">
    <div class="card-body table-responsive">
      <table class="table table-bordered align-middle">
        <thead class="table-light">
          <tr>
            <th>#</th>
            <th>Image</th>
            <th>Title</th>
            <th>Date</th>
            <th>Location</th>
            <th>Type</th>
            <th width="120">Action</th>
          </tr>
        </thead>
        <tbody>
          @forelse($events as $event)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>
              <img src="{{ asset('storage/'.$event->image) }}"
                   width="70" class="rounded">
            </td>
            <td>{{ $event->title }}</td>
            <td>{{ \Carbon\Carbon::parse($event->event_date)->format('d M Y') }}</td>
            <td>{{ $event->location }}</td>
            <td>
              <span class="badge {{ $event->type=='upcoming'?'bg-success':'bg-secondary' }}">
                {{ ucfirst($event->type) }}
              </span>
            </td>
            <td>
              <form action="{{ route('admin.events.destroy',$event->id) }}" method="POST">
                @csrf
                @method('DELETE')
                <button class="btn btn-sm btn-danger" title="Delete"
                        onclick="return confirm('Delete this event?')">
                  <i class="bi bi-trash"></i>
                </button>
              </form>
              <a class="btn btn-sm btn-warning" href="{{route('admin.events.edit',$event->id)}}" title="Edit">   <i class="bi bi-pencil-square"></i> </a>
            </td>
          </tr>
          @empty
          <tr>
            <td colspan="7" class="text-center text-muted">No events found</td>
          </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </div>

</div>
@endsection
