@extends('layouts.admin')

@section('title', 'Add New Careers')

@section('content')

<h4>Add Job</h4>

<form method="POST" action="{{ route('admin.careers.store') }}">
@csrf

<div class="row">
    <div class="col-md-6 mb-3">
        <label>Title</label>
        <input name="title" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Location</label>
        <input name="location" class="form-control" required>
    </div>

    <div class="col-md-6 mb-3">
        <label>Experience</label>
        <input name="experience" class="form-control" required>
    </div>

    <div class="col-md-12 mb-3">
        <label>Description</label>
        <textarea name="description" rows="4" class="form-control"></textarea>
    </div>

    <div class="col-md-3 mb-3">
        <label>Status</label>
        <select name="is_active" class="form-control">
            <option value="1">Active</option>
            <option value="0">Inactive</option>
        </select>
    </div>
</div>

<button class="btn btn-success">Save</button>
</form>


@endsection