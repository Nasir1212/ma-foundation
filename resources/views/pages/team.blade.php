@extends('layouts.app')
@section('title', 'Our Team - M&A Foundation')
@section('content')


<!-- TEAM PAGE -->
{{-- <section class="py-5 bg-light">
  <div class="container"> --}}

    <!-- PAGE HEADER -->
    {{-- <div class="text-center mb-5">
      <h2 class="fw-bold section-title">Our Leadership & Team</h2>
      <p class="text-muted col-lg-8 mx-auto">
        Meet the dedicated people working behind the scenes to drive our mission
        with integrity, transparency, and compassion.
      </p>
    </div> --}}

    <!-- HERO -->
<section class="hero text-center " ‍style="background-img:url('https://images.unsplash.com/photo-1556761175-4b46a572b786?auto=format&fit=crop&w=1600&q=80')">
    <div class="container">
        <h1 class="display-4 fw-bold _text_light ">Our Leadership & Team</h1>
        <p class="lead mt-3 _text_light text-center"> Meet the dedicated people working behind the scenes to drive our mission
        with integrity, transparency, and compassion.</p>
       
    </div>
</section>


    <!-- FOUNDER SECTION -->
    <div class="row align-items-center mb-5">
      <div class="col-md-5">
        <img src="https://images.unsplash.com/photo-1522075469751-3a6694fb2f61"
             class="img-fluid rounded shadow"
             alt="Founder">
      </div>

      <div class="col-md-7">
        <h3 class="fw-bold">Founder & President</h3>
        <h5 class="text-success">Md. Example Name</h5>
        <p class="mt-3 text-muted text-justify">
          M&A Foundation was founded with a vision to restore dignity,
          hope, and self-reliance among underprivileged communities.
          Our work is guided by transparency, accountability, and compassion.
        </p>

        <div class="d-flex gap-3 mt-3">
          <a href="#" class="text-success fs-5"><i class="bi bi-linkedin"></i></a>
          <a href="#" class="text-success fs-5"><i class="bi bi-facebook"></i></a>
          <a href="#" class="text-success fs-5"><i class="bi bi-envelope"></i></a>
        </div>
      </div>
    </div>

    <!-- CORE TEAM -->
    <h4 class="fw-bold text-center mb-4">Core Management Team</h4>

    <div class="row g-4">

      <!-- MEMBER 1 -->
      <div class="col-md-4">
        <div class="card border-0 shadow h-100 text-center">
          <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2"
               class="card-img-top" style="height:320px;object-fit:cover;">
          <div class="card-body">
            <h5 class="fw-bold">Ayesha Rahman</h5>
            <p class="text-success mb-1">Program Director</p>
            <p class="small">
              Oversees all humanitarian programs and ensures impact delivery.
            </p>

            <div class="d-flex justify-content-center gap-3">
              <a href="#" class="text-success"><i class="bi bi-linkedin"></i></a>
              <a href="#" class="text-success"><i class="bi bi-facebook"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- MEMBER 2 -->
      <div class="col-md-4">
        <div class="card border-0 shadow h-100 text-center">
          <img src="https://images.unsplash.com/photo-1527980965255-d3b416303d12"
               class="card-img-top" style="height:320px;object-fit:cover;">
          <div class="card-body">
            <h5 class="fw-bold">Abdul Karim</h5>
            <p class="text-success mb-1">Finance & Compliance</p>
            <p class="small">
              Manages funds, audits, and financial transparency.
            </p>

            <div class="d-flex justify-content-center gap-3">
              <a href="#" class="text-success"><i class="bi bi-linkedin"></i></a>
              <a href="#" class="text-success"><i class="bi bi-envelope"></i></a>
            </div>
          </div>
        </div>
      </div>

      <!-- MEMBER 3 -->
      <div class="col-md-4">
        <div class="card border-0 shadow h-100 text-center">
          <img src="https://images.unsplash.com/photo-1547425260-76bcadfb4f2c"
               class="card-img-top" style="height:320px;object-fit:cover;">
          <div class="card-body">
            <h5 class="fw-bold">Sajid Hasan</h5>
            <p class="text-success mb-1">Operations Manager</p>
            <p class="small">
              Coordinates logistics, volunteers, and field operations.
            </p>

            <div class="d-flex justify-content-center gap-3">
              <a href="#" class="text-success"><i class="bi bi-linkedin"></i></a>
              <a href="#" class="text-success"><i class="bi bi-facebook"></i></a>
            </div>
          </div>
        </div>
      </div>

    </div>

    <!-- BOARD MEMBERS -->
    <div class="mt-5">
      <h4 class="fw-bold text-center mb-4">Board Members & Advisors</h4>

      <div class="row g-4 text-center">
        <div class="col-md-3">
          <div class="p-4 bg-white shadow rounded">
            <h6 class="fw-bold">Dr. Mahmud Ali</h6>
            <p class="small text-muted">Board Advisor</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="p-4 bg-white shadow rounded">
            <h6 class="fw-bold">Fatema Khan</h6>
            <p class="small text-muted">Legal Advisor</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="p-4 bg-white shadow rounded">
            <h6 class="fw-bold">Engr. Rahat Islam</h6>
            <p class="small text-muted">Technical Advisor</p>
          </div>
        </div>

        <div class="col-md-3">
          <div class="p-4 bg-white shadow rounded">
            <h6 class="fw-bold">Donor Representative</h6>
            <p class="small text-muted">Community Liaison</p>
          </div>
        </div>
      </div>
    </div>

  </div>
</section>
@endsection