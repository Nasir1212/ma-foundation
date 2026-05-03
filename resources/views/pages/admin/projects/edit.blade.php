@extends('layouts.admin')
@section('title','Edit Project')

@section('content')

<h4 class="mb-3">Edit Project</h4>

<form method="POST" enctype="multipart/form-data"
      action="{{ route('admin.projects.update',$project->id) }}">
@csrf
@method('PUT')

<input name="title" value="{{ $project->title }}" class="form-control mb-2">

<select name="type" class="form-control mb-2">
  <option value="ongoing" @selected($project->type=='ongoing')>Ongoing</option>
  <option value="future" @selected($project->type=='future')>Future</option>
</select>

<textarea name="description" class="form-control mb-2">
{{ $project->description }}
</textarea>

@if($project->image)
  <img src="{{ asset('storage/'.$project->image) }}" width="120" class="mb-2">
@endif

<input type="file" name="image" class="form-control mb-2">

<div class="form-check mb-3">
  <input type="checkbox" name="donatable" value="1"
         @checked($project->donatable) class="form-check-input">
  <label class="form-check-label">Enable Donate Button</label>
</div>

<button class="btn btn-primary">Update</button>
<a href="{{ route('admin.projects.index') }}" class="btn btn-secondary">Back</a>

</form>
@endsection
