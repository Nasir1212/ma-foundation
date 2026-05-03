@extends('layouts.app')
@section('title', 'Member Area - M&A Foundation')
@section('content')
<!-- HERO SECTION -->

<!-- BECOME A MEMBER PAGE -->
<section class="py-5" style="background:#f8f9fa;">
  <div class="container-fluid">

    <!-- Header -->
    <div class="text-center mb-5 hero">
      <h1 class="fw-bold">Become a Member</h1>
      <p class="text-white lead mb-0 text-center">
        Join us to serve humanity and build a better, self-reliant society
      </p>
    </div>

    <div class="row align-items-center">

      <!-- Left Content -->
      <div class="col-lg-6 mb-4">
        <img 
          src="https://images.unsplash.com/photo-1521791136064-7986c2920216?auto=format&fit=crop&w=900&q=80" 
          class="img-fluid rounded shadow-sm" 
          alt="Become a Member">
      </div>

      <!-- Right Content -->
      <div class="col-lg-6">
        <h3 class="mb-3">Why Become a Member?</h3>
        <p>
          By becoming a member of our foundation, you become a part of a long-term
          mission to support poor, needy and underprivileged people. Your participation
          helps us expand our ongoing and future projects sustainably.
        </p>

        <ul class="list-group list-group-flush mb-4">
          <li class="list-group-item">✔ Participate in social and humanitarian activities</li>
          <li class="list-group-item">✔ Support education, health and livelihood projects</li>
          <li class="list-group-item">✔ Help empower poor men, women and children</li>
          <li class="list-group-item">✔ Be part of transparent and politics-free initiatives</li>
          <li class="list-group-item">✔ Contribute ideas and leadership for future projects</li>
        </ul>

        <p class="fw-semibold">
          Membership is open to all individuals who believe in honesty, humanity,
          self-reliance and social responsibility.
        </p>
      </div>
    </div>

    <!-- Membership Form -->
    <div class="row mt-5">
      <div class="col-lg-8 mx-auto">
        <div class="card shadow-sm">
          <div class="card-body">
            <h4 class="mb-4 text-center">Membership Application Form</h4>

            <form action="{{ route('member.store') }}" method="POST">
              @csrf
              <div class="row g-3">

                <div class="col-md-6">
                  <label class="form-label">Full Name</label>
                  <input type="text" value="{{old('name')}}" name="name" class="form-control" placeholder="Enter your full name">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Email Address</label>
                  <input type="email" value="{{old('email')}}" name="email" class="form-control" placeholder="Enter your email">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Phone Number</label>
                  <input type="text" value="{{old('phone')}}" name="phone" class="form-control" placeholder="Enter phone number">
                </div>

                <div class="col-md-6">
                  <label class="form-label">Profession</label>
                  <input type="text" value="{{old('profession')}}" name="profession" class="form-control" placeholder="Your profession">
                </div>

                <div class="col-md-12">
                  <label class="form-label">Address</label>
                  <textarea class="form-control" value="{{old('address')}}" name="address" rows="2" placeholder="Your address"></textarea>
                </div>

                <div class="col-md-12">
                  <label class="form-label">Why do you want to become a member?</label>
                  <textarea class="form-control" value="{{old('reason')}}" name="reason" rows="3" placeholder="Write briefly"></textarea>
                </div>

              </div>

              <div class="text-center mt-4">
                <button type="submit" class="btn btn-success px-5">
                  Submit Application
                </button>
              </div>

            </form>

          </div>
        </div>
      </div>
    </div>

    <!-- Footer Note -->
    <div class="text-center mt-4 text-muted">
      <small>
        * Membership approval is subject to review by the foundation committee.
      </small>
    </div>

  </div>
</section>


@endsection