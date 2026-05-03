@extends('layouts.app')
@section('title', 'My Profile - M&A Foundation')

@section('content')
<section class="py-5 bg-light min-vh-100" style="margin-top: 10rem">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-success text-white p-4">
                        <div class="d-flex align-items-center">
                            <div class="bg-white text-success rounded-circle d-flex align-items-center justify-content-center fw-bold fs-3" style="width: 70px; height: 70px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <div class="ms-3">
                                <h4 class="mb-0 fw-bold text-white">{{ $user->name }}</h4>
                                <p class="mb-0 small opacity-75  text-white">Community Member</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-body p-4">
                        <h5 class="fw-bold mb-4">Personal Information</h5>
                        
                        <div class="row">
                            <div class="col-sm-6 mb-3">
                                <label class="text-muted small d-block"> Name</label>
                                <span class="fw-semibold">{{ $user->name }}</span>
                            </div>
                            {{-- <div class="col-sm-6 mb-3">
                                <label class="text-muted small d-block">Last Name</label>
                                <span class="fw-semibold">{{ $user->last_name }}</span>
                            </div> --}}
                            <div class="col-sm-6 mb-3">
                                <label class="text-muted small d-block">Email Address</label>
                                <span class="fw-semibold">{{ $user->email }}</span>
                            </div>
                            <div class="col-sm-6 mb-3">
                                <label class="text-muted small d-block">Joined Date</label>
                                <span class="fw-semibold">{{ $user->created_at->format('M d, Y') }}</span>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex gap-2">
                            {{-- <a href="#" class="btn btn-success px-4">Edit Profile</a> --}}
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger">Sign Out</button>
                            </form>
                            @if(auth()->user()->is_admin ==1)
                            <a class="btn btn-sm btn-outline-success" href="{{route('admin.dashboard')}}"> Admin </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection