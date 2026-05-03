@extends('layouts.admin')
@section('title','Projects')

@section('content')

<div class="d-flex justify-content-between mb-3">
  <h4>Projects</h4>
  <a href="{{ route('admin.projects.create') }}" class="btn btn-success">
    + Add Project
  </a>
</div>


<table class="table table-bordered table-hover">
  <thead class="table-dark">
    <tr>
      <th>#</th>
      <th>Image</th>
      <th>Title</th>
      <th>Type</th>
      <th>Donate</th>
      <th>Action</th>
    </tr>
  </thead>

  <tbody>
    @foreach($projects as $project)
    <tr>
      <td>{{ $loop->iteration }}</td>
      <td>
        @if($project->image)
          <img src="{{ asset('storage/'.$project->image) }}" width="70">
        @endif
      </td>
      <td>{{ $project->title }}</td>
      <td>
        <span class="badge bg-info">{{ ucfirst($project->type) }}</span>
      </td>
      <td>
        {{ $project->donatable ? 'Yes' : 'No' }}
      </td>
      <td>
        <a href="{{ route('admin.projects.edit',$project->id) }}" class="btn btn-sm btn-primary">Edit</a>

        <form action="{{ route('admin.projects.destroy',$project->id) }}"
              method="POST" class="d-inline">
          @csrf
          @method('DELETE')
          <button onclick="return confirm('Delete this project?')"
                  class="btn btn-sm btn-danger">
            Delete
          </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

@endsection
