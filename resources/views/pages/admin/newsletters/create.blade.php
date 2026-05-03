@extends('layouts.admin')
@section('title', 'Send Newsletter - M&A Foundation')
    
@section('content')
<div class="container-fluid">

  <h4 class="mb-4">Send Newsletter</h4>

  <div class="card">
    <div class="card-body">

      <form method="POST" action="{{ route('admin.newsletters.send') }}">
        @csrf

        <div class="mb-3">
          <label>Subject</label>
          <input type="text" name="subject" class="form-control" required>
        </div>

        <div class="mb-3">
          <label>Message</label>
          <textarea name="message" rows="6" class="form-control" required></textarea>
        </div>

        <button class="btn btn-success">Send Newsletter</button>
      </form>

    </div>
  </div>

</div>
@endsection
