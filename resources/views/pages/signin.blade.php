@extends('layouts.app')
@section('title', 'Sign In - M&A Foundation')
@section('content')

<section class="min-vh-100 d-flex align-items-center bg-light mt-5 mb-5">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-5 col-md-7">

        <div class="card shadow border-0">
          <div class="card-body p-4">
            <div class="text-center mb-4">
              <h3 class="fw-bold text-success">Sign In</h3>
              <p class="text-muted text-center">Welcome back to M&A Foundation</p>
            </div>

            <form method="POST" action="{{route('signin.store')}}">
              <div class="mb-3">
                <label class="form-label">Email address</label>
                <input type="email" name="email" class="form-control" placeholder="Enter your email">
              </div>
              @csrf
              <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" placeholder="Enter password">
              </div>

              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="form-check">
                  <input class="form-check-input" type="checkbox" name="remember">
                  <label class="form-check-label" for="remember">
                    Remember me
                  </label>
                </div>
                <a href="{{route('password.request')}}" class="text-decoration-none small">Forgot password?</a>
              </div>

              <div class="d-grid">
                <button class="btn btn-success btn-lg">Sign In</button>
              </div>
            </form>

            <p class="text-center mt-4 mb-0">
              Don’t have an account?
              <a href="{{route('signup')}}" class="text-decoration-none fw-semibold">Sign Up</a>
            </p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>
@endsection
