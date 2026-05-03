@extends('layouts.app')
@section('title', 'Sign Up - M&A Foundation')

@section('content')

<section class="min-vh-100 d-flex align-items-center bg-light mt-5 mb-5">
  <div class="container mt-5 mb-5">
    <div class="row justify-content-center mt-5 mb-5">
      <div class="col-lg-6 col-md-8">

        <div class="card shadow border-0">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <h3 class="fw-bold text-success">Create Account</h3>
              <p class="text-muted text-center">Join M&A Foundation community</p>
            </div>

            <form method="POST" action="
            {{ route('signup.store') }}
             ">
  @csrf

  {{-- Error show --}}
  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="row">
    <div class="col-md-6 mb-3">
      <label class="form-label">First Name</label>
      <input type="text" name="first_name"
        value="{{ old('first_name') }}"
        class="form-control @error('first_name') is-invalid @enderror">

      @error('first_name')
        <div class="invalid-feedback">{{ $message }}</div>
      @enderror
    </div>

    <div class="col-md-6 mb-3">
      <label class="form-label">Last Name</label>
      <input type="text" name="last_name"
        value="{{ old('last_name') }}"
        class="form-control @error('last_name') is-invalid @enderror">
    </div>
  </div>

  <div class="mb-3">
    <label class="form-label">Email address</label>
    <input type="email" name="email"
      value="{{ old('email') }}"
      class="form-control @error('email') is-invalid @enderror">

    @error('email')
      <div class="invalid-feedback">{{ $message }}</div>
    @enderror
  </div>

  <div class="mb-3">
    <label class="form-label">Password</label>
    <input type="password" name="password"
      class="form-control @error('password') is-invalid @enderror">
  </div>

  <div class="mb-3">
    <label class="form-label">Confirm Password</label>
    <input type="password" name="password_confirmation"
      class="form-control">
  </div>

  <div class="form-check mb-3">
    <input class="form-check-input" type="checkbox" name="terms" value="1">
    <label class="form-check-label">
      I agree to the Terms & Conditions
    </label>
  </div>

  <div class="d-grid">
    <button class="btn btn-success btn-lg">Sign Up</button>
  </div>
</form>

            <p class="text-center mt-4 mb-0">
              Already have an account?
              <a href="{{route('signin')}}" class="text-decoration-none fw-semibold">Sign In</a>
            </p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection