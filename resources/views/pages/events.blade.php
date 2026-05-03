@extends('layouts.app')
@section('title', 'Our Events & Initiatives - M&A Foundation')
@push('css')
<style>
@media (max-width: 575.98px) {
  .incubation-idea-container-h2{
    font-size: 20px;
 }

  .incubation-idea-container-p{
    font-size: 12px;
    font-weight: bold;
    text-align: justify;
  }
 
}
</style>
@endpush
@section('content')

<!-- HERO -->
<section class="hero  text-white text-center fade-in"
  style="background:linear-gradient(rgba(0,0,0,.6),rgba(15 157 88 / 46%)),
  url('https://images.unsplash.com/photo-1521737604893-d14cc237f11d') center/cover fixed no-repeat;padding:120px 0;">
  <div class="container">
    <h1 class="fw-bold _text_light">Our Events & Initiatives</h1>
    <p class="lead col-lg-8 mx-auto _text_light text-center">
      Innovative charity events designed to create sustainable social impact.
    </p>
  </div>
</section>


<!-- UPCOMING EVENTS -->
<section class="py-5">
  <div class="container fade-in">
    <h2 class="fw-bold mb-4 text-center">🌱 Upcoming Events</h2>

    <div class="row g-4">
      <!-- Event Card -->
      {{-- <div class="col-md-4">
        <div class="card h-100 shadow-sm">
          <img src="https://images.unsplash.com/photo-1509099836639-18ba1795216d"
               class="card-img-top" alt="Event">
          <div class="card-body">
            <span class="badge bg-success mb-2">Fundraiser</span>
            <h5 class="card-title">Flood Relief Innovation Camp</h5>
            <p class="small text-muted">
              📅 15 Aug 2025 • 📍 Dhaka
            </p>
            <p class="card-text">
              A collaborative charity drive combining donations,
              volunteers, and rapid-response innovation.
            </p>
            <button class="btn btn-success w-100"
              data-bs-toggle="modal" data-bs-target="#registerModal">
              Join Event
            </button>
          </div>
        </div>
      </div>

      <!-- Another -->
      <div class="col-md-4">
        <div class="card h-100 shadow-sm fade-in">
          <img src="https://images.unsplash.com/photo-1593113630400-ea4288922497"
               class="card-img-top" alt="Event">
          <div class="card-body">
            <span class="badge bg-warning text-dark mb-2">Charity Drive</span>
            <h5 class="card-title">Food & Shelter Hackathon</h5>
            <p class="small text-muted">
              📅 5 Sep 2025 • 📍 Chattogram
            </p>
            <p class="card-text">
              Volunteers, donors, and planners unite to solve
              shelter & food distribution challenges.
            </p>
            <button class="btn btn-success w-100"
              data-bs-toggle="modal" data-bs-target="#registerModal">
              Participate
            </button>
          </div>
        </div>
      </div> --}}

      @foreach($upcoming as $event)
<div class="col-md-4">
  <div class="card h-100 shadow-sm">
    <img style="height: 18rem;" src="{{ asset('storage/'.$event->image) }}" class="card-img-top">

    <div class="card-body">
      <span class="badge bg-success mb-2">{{ $event->badge }}</span>
      <h5>{{ $event->title }}</h5>

      <p class="small text-muted">
        📅 {{ $event->event_date->format('d M Y') }} • 📍 {{ $event->location }}
      </p>

      <p>{{ $event->description }}</p>

      <button class="btn btn-success w-100"
        data-bs-toggle="modal"
        data-bs-target="#registerModal"
        onclick="setEvent({{ $event->id }})">
        Join Event
      </button>
    </div>
  </div>
</div>
@endforeach

    </div>
  </div>
</section>

<!-- PAST EVENTS -->
<section class="py-5 bg-light">
  <div class="container fade-in">
    <h2 class="fw-bold mb-4 text-center">📸 Past Events Impact</h2>

    <div class="row g-3">
      {{-- @for($i=1;$i<=6;$i++)
      <div class="col-6 col-md-4">
        <div class="overflow-hidden rounded shadow-sm">
          <img src="https://images.unsplash.com/photo-1488521787991-ed7bbaae773c"
               class="img-fluid hover-scale" alt="Past Event">
        </div>
      </div>
      @endfor --}}

            @foreach($past as $event)
<div class="col-md-4">
  <div class="card h-100 shadow-sm">
    <img style="height: 18rem;" src="{{ asset('storage/'.$event->image) }}" class="card-img-top">

    <div class="card-body">
      <span class="badge bg-success mb-2">{{ $event->badge }}</span>
      <h5>{{ $event->title }}</h5>

      <p class="small text-muted">
        📅 {{ $event->event_date->format('d M Y') }} • 📍 {{ $event->location }}
      </p>

      <p>{{ $event->description }}</p>

   
    </div>
  </div>
</div>
@endforeach
    </div>
  </div>
</section>

<!-- INCUBATION IDEA -->
<section class="py-5 text-center incubation-idea">
  <div class="container fade-in incubation-idea-container">
    <h2 class="fw-bold mb-3 incubation-idea-container-h2">🚀 Event Incubation Model</h2>
    <p class="lead col-lg-9 mx-auto incubation-idea-container-p">
      Our events are designed as incubation platforms where
      donors, volunteers, and innovators collaborate to build
      scalable humanitarian solutions.
    </p>

    <div class="row mt-4">
      <div class="col-md-4">
        <h5>💡 Idea</h5>
        <p>Identify real-world community problems</p>
      </div>
      <div class="col-md-4">
        <h5>🤝 Collaboration</h5>
        <p>Bring donors, volunteers & experts together</p>
      </div>
      <div class="col-md-4">
        <h5>📈 Impact</h5>
        <p>Transform ideas into sustainable relief programs</p>
      </div>
    </div>
  </div>
</section>

<!-- REGISTER MODAL -->
<div class="modal fade" id="registerModal">
  <div class="modal-dialog modal-dialog-centered">
    <form method="POST" action="{{ route('event.register') }}" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Event Registration</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <input class="form-control mb-3" name="name" placeholder="Full Name" required>
        <input class="form-control mb-3" name="email" placeholder="Email" required>
        <input class="form-control mb-3" name="phone" placeholder="Phone">
        <input class="form-control mb-3" name="event_id" type="hidden">
        <select class="form-select" name="role">
          <option value="volunteer">Volunteer</option>
          <option value="participant">Participant</option>
          <option value="donor">Donor</option>
        </select>
      </div>

      <div class="modal-footer">
        <button class="btn btn-success w-100">Submit Registration</button>
      </div>
    </form>
  </div>
</div>

@push('js')
<script>
  function setEvent(evt_id){
    document.getElementsByName('event_id')[0].value = evt_id;
  }
</script>
@endpush

@endsection
