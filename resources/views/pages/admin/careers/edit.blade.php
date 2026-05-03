@extends('layouts.admin')

@section('title', 'Update Careers')

@section('content')

<h4>Edit Job</h4>

<form method="POST" action="{{ route('admin.careers.update',$career->id) }}">
@csrf

@method('PUT')

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Title</label>
        <input name="title" value="{{$career->title}}" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Location</label>
        <input name="location"  value="{{$career->location}}" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Experience</label>
        <input name="experience"  value="{{$career->experience}}" class="form-control" required>
    </div>

    <div class="col-md-12 mb-3">
        <label>Description</label>
        <textarea name="description"  rows="4" class="form-control">{{$career->description}}</textarea>
    </div>

    <div class="col-md-3 mb-3">
        <label>Status</label>
        <select name="is_active" class="form-control">
            <option  {{$career->is_active == 1 ? 'selected':'' }} value="1">Active</option>
            <option  {{$career->is_active == 0 ? 'selected':'' }} value="0">Inactive</option>
        </select>
    </div>
</div>

<button class="btn btn-success">Update</button>
</form>


@endsection