@extends('layouts.admin')

@section('title','Add Event')

@section('content')
<div class="container-fluid">

  <h4 class="fw-bold mb-3">➕ Add New Event</h4>

  <div class="card shadow-sm">
    <div class="card-body">

      <form action="{{ route('admin.events.store') }}"
            method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Event Title</label>
            <input type="text" name="title"
                   class="form-control" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Badge</label>
            <input type="text" name="badge"
                   class="form-control"
                   placeholder="Fundraiser / Charity Drive">
          </div>

          <div class="col-md-4">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date"
                   class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Location</label>
            <input type="text" name="location"
                   class="form-control" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Event Type</label>
            <select name="type" class="form-select">
              <option value="upcoming">Upcoming</option>
              <option value="past">Past</option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4" required></textarea>
          </div>

          <div class="col-12">
            <label class="form-label">Event Image</label>
            <input type="file" name="image"
                   class="form-control" required>
          </div>

        </div>

        <div class="mt-4">
          <button class="btn btn-success px-4">
            💾 Save Event
          </button>
          <a href="{{ route('admin.events.index') }}"
             class="btn btn-secondary">
            Cancel
          </a>
        </div>

      </form>

    </div>
  </div>

</div>
@endsection
