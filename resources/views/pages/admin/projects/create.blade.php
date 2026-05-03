@extends('layouts.admin')

@section('title', 'Add New Project')

@section('content')

<h4>Add Program </h4>
<form method="POST" enctype="multipart/form-data" action="{{ route('admin.projects.store') }}">
@csrf

<input class="form-control mb-2" name="title" placeholder="Project Title">

<select name="type" class="form-control mb-2">
  <option value="ongoing">Ongoing</option>
  <option value="future">Future</option>
</select>

<textarea class="form-control mb-2" name="description"></textarea>

<input type="file" name="image" class="form-control mb-2">

<button class="btn btn-success">Save</button>
</form>



@endsection