@extends('layouts.admin')
@section('title', 'Careers')
@section('content')
<div class="container-fluid">

  <div class="d-flex justify-content-between align-items-center mb-3">

    <h4>Job Positions</h4>
    <a href="{{ route('admin.careers.create') }}" class="btn btn-primary">+ Add Job</a>
</div>

<table class="table table-bordered bg-white shadow-sm">
    <thead>
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Location</th>
            <th>Experience</th>
            <th> Applied </th>

            <th>Status</th>
            <th width="180">Action</th>
        </tr>
    </thead>
    <tbody>
    @foreach($careers as $job)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $job->title }}</td>
            <td>{{ $job->location }}</td>
            <td>{{ $job->experience }}</td>
            <td> ‍<a href="{{route('admin.careers.applied',$job->id)}}" class="btn btn-sm btn-primary"> {{ $job->applications_count??0  }} </a>  </td>
          
            <td>
                <span class="badge bg-{{ $job->is_active ? 'success' : 'secondary' }}">
                    {{ $job->is_active ? 'Active' : 'Inactive' }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.careers.edit', $job->id) }}" class="btn btn-sm btn-warning">Edit</a>

                <form action="{{ route('admin.careers.destroy', $job->id) }}"
                      method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-danger"
                            onclick="return confirm('Delete this job?')">
                        Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
    
</table>
</div>

@endsection