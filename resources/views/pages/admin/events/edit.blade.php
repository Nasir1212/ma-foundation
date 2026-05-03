@extends('layouts.admin')
@section('title','Edit Event')

@section('content')
<div class="container-fluid">

  <h4 class="fw-bold mb-3">✏️ Edit Event</h4>

  <div class="card shadow-sm">
    <div class="card-body">

      <form action="{{ route('admin.events.update',$event->id) }}"
            method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row g-3">

          <div class="col-md-6">
            <label class="form-label">Event Title</label>
            <input type="text" name="title"
                   class="form-control"
                   value="{{ old('title',$event->title) }}" required>
          </div>

          <div class="col-md-6">
            <label class="form-label">Badge</label>
            <input type="text" name="badge"
                   class="form-control"
                   value="{{ old('badge',$event->badge) }}">
          </div>

          <div class="col-md-4">
            <label class="form-label">Event Date</label>
            <input type="date" name="event_date"
                   class="form-control"
                   value="{{ $event->event_date->format('Y-m-d') }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Location</label>
            <input type="text" name="location"
                   class="form-control"
                   value="{{ old('location',$event->location) }}" required>
          </div>

          <div class="col-md-4">
            <label class="form-label">Type</label>
            <select name="type" class="form-select">
              <option value="upcoming" @selected($event->type=='upcoming')>
                Upcoming
              </option>
              <option value="past" @selected($event->type=='past')>
                Past
              </option>
            </select>
          </div>

          <div class="col-12">
            <label class="form-label">Description</label>
            <textarea name="description"
                      class="form-control"
                      rows="4">{{ old('description',$event->description) }}</textarea>
          </div>

          <div class="col-12">
            <label class="form-label">Current Image</label><br>
            <img src="{{ asset('storage/'.$event->image) }}"
                 width="120" class="rounded mb-2">
          </div>

          <div class="col-12">
            <label class="form-label">Change Image (optional)</label>
            <input type="file" name="image" class="form-control">
          </div>

        </div>

        <div class="mt-4">
          <button class="btn btn-success px-4">💾 Update</button>
          <a href="{{ route('admin.events.index') }}"
             class="btn btn-secondary">Back</a>
        </div>

      </form>

    </div>
  </div>

</div>
@endsection
