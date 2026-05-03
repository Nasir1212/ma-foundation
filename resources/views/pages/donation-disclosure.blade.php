    @extends('layouts.app')
@section('title', 'Donation Disclosure - M&A Foundation')
@section('content')
<!-- DONATION DISCLOSURE CONTENT -->
<!-- HERO SECTION -->

<section class="py-5 text-white hero" >
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <h1 class="fw-bold display-5 text-white text-center">Donation Disclosure</h1>
        <p class="lead mb-0 text-white text-center text-center">
          Transparency and trust are at the heart of M&A Foundation.
        </p>
      <div class="text-center">
        <a href="{{ route('donation') }}" class="btn btn-light btn-lg mt-4">
          Donate Now
        </a>
     </div>
      </div>
      
    </div>
  </div>
</section>


<section class=" container-fluid m-5 bg-light">
  <div class=" fade-in">
    <div class="row justify-content-center">
      <div class="col-lg-10 col-md-12">

        <div class="card shadow-sm border-0 mb-4 mt-4">
          <div class="card-body">
            <h5 class="fw-semibold">1. Use of Donations</h5>
            <p class="text-muted">
              All donations made to <strong>MA Foundation</strong> are used strictly
              for charitable and humanitarian purposes.
            </p>
            <ul class="text-muted">
              <li>Medical support for the poor</li>
              <li>Food distribution</li>
              <li>Education & orphan care</li>
              <li>Emergency relief programs</li>
            </ul>
          </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <h5 class="fw-semibold">2. Transparency & Accountability</h5>
            <p class="text-muted">
              We maintain accurate records and ensure responsible use of donations.
            </p>
          </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <h5 class="fw-semibold">3. No Personal Benefit</h5>
            <p class="text-muted">
              Donations are never used for personal or private benefit.
            </p>
          </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <h5 class="fw-semibold">4. Refund Policy</h5>
            <p class="text-muted">
              Donations are non-refundable. Mistaken payments may be reviewed within
              7 days.
            </p>
          </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <h5 class="fw-semibold">5. Payment Security</h5>
            <p class="text-muted">
              All transactions are processed through secure payment gateways.
            </p>
          </div>
        </div>

        <div class="card shadow-sm border-0 mb-4">
          <div class="card-body">
            <h5 class="fw-semibold">6. Contact Information</h5>
            <p class="mb-0">
              📧 info@moinandanjufoundation.com <br>
              📞 +1-203-534-6163
            </p>
          </div>
        </div>

      </div>
    </div>
  </div>
</section>


@endsection