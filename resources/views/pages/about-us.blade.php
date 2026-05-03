@extends('layouts.app')
@section('title', 'About Us - M&A Foundation')
@push('css')
<style>

.section-title { color:#0f9d58; font-weight:700; margin-bottom:1.5rem; } 

/* .hero { 
    background: linear-gradient(rgba(15,157,88,0.6), rgba(11,110,63,0.6)), 
    url('https://images.unsplash.com/photo-1503676260728-66273c2fd55f?auto=format&fit=crop&w=1400&q=80') center/cover no-repeat; 
    color:white; padding:150px 0; text-align:center; 
} */
.hero h1 { font-weight:700; font-size:3rem; }

.hero p { font-size:1.25rem; margin-bottom:20px; }

/* .btn-donate { background:#0f9d58; color:#fff; font-weight:600; padding:12px 30px; border-radius:30px; transition:0.3s; }
.btn-donate:hover { background:#0b6e3f; color:#fff; }
.card-team { border:none; border-radius:12px; box-shadow:0 6px 20px rgba(0,0,0,0.08); transition:0.3s; overflow:hidden; } */
.card-team:hover { transform:translateY(-5px); }
.card-team img { width:100%; height:320px; object-fit:cover; }
.impact-number { font-size:2.5rem; font-weight:700; color:#0f9d58; }
.fade-in { opacity:0; transition:opacity 1s ease-in-out, transform 1s ease-in-out; transform: translateY(30px); }
.fade-in.visible { opacity:1; transform: translateY(0); }
.bg-section { background-size:cover; background-position:center; border-radius:12px; overflow:hidden; } 

</style>
@endpush
@section('content')
<!-- HERO -->
<section class="hero">
  <div class="container">
    <h1 class="animate__animated animate__fadeInDown _text_light text-center ">About M&A Foundation</h1>
    <p class="animate__animated animate__fadeInUp _text_light text-center text-center">Delivering Hope, Dignity & Support to Vulnerable Communities</p>

  </div>
</section>

<!-- WHO WE ARE -->
<section class="py-5">
  <div class="container text-center fade-in">
    <h2 class="section-title">Who We Are</h2>
    <p class="col-lg-8 mx-auto text-justify">

      The Moinuddin & Anjuman Foundation is a non-profit, humanitarian, and purpose-driven organization dedicated to uplifting communities. Through education and healthcare initiatives, we aim to transform compassion into lasting impact, building a more equitable future for all.

      
    </p>
  </div>
</section>

<!-- VISION & MISSION -->
<section class="py-5 bg-light">
  <div class="container fade-in">
    <h2 class="section-title text-center">Our Vision & Mission</h2>
    <div class="row g-4 mt-4">
      <div class="col-md-6">
        <div class="p-4 bg-white rounded shadow text-center">
          <h5 class="fw-bold mb-3">Our Vision</h5>
          <p>Our vision is a world defined by dignity and opportunity; ensuring no individual is left behind in the pursuit of a better life. We aim to create a society where every individual has access to basic needs, education, healthcare, and dignity.</p>
          <img data-src="{{asset('/assets/img/a_3.jpg')}}" alt="Vision" class="img-fluid rounded lazyload mt-3">
        </div>
      </div>
      <div class="col-md-6">
        <div class="p-4 bg-white rounded shadow text-center">
          <h5 class="fw-bold mb-3">Our Mission</h5>
          <p> Enhance Socio-Economic Security,
​Strengthen Capacity,
​Develop Skills and Linkages,
​Promote Sustainability,
​Efficient Humanitarian Aid,
​Compassionate Empowerment </p>
          <img data-src="{{asset('/assets/img/a_2.jpg')}}" alt="Mission" class="img-fluid rounded lazyload mt-3">
        </div>
      </div>
    </div>
  </div>
</section>

<!-- HISTORY -->
<section class="py-5">
  <div class="container fade-in">
    <h2 class="section-title text-center">Our Story</h2>
    <div class="row g-4 align-items-center mt-4">
      <div class="col-md-6">
        <img data-src="{{asset('/assets/img/a_1.jpg')}}" class="img-fluid rounded lazyload" alt="Our Story">
      </div>
      <div class="col-md-6">
        <p style="text-align: justify">Founded in 2018, M&A Foundation has worked tirelessly to provide support for vulnerable populations, including disaster relief for flood-affected families, educational support for children, and health initiatives. From small beginnings, we now operate nationwide, reaching thousands of lives every year.</p>
        <p style="text-align: justify">Through strategic partnerships and a dedicated team, we ensure every donation is effectively utilized to create meaningful and lasting impact.</p>
      </div>
    </div>
  </div>
</section>

<!-- TEAM -->
<section class="py-5 bg-light">
  <div class="container fade-in">
    <h2 class="section-title text-center mb-4">Meet Our Team</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="card-team">
          <img data-src="https://img.freepik.com/free-photo/portrait-white-man-isolated_53876-40306.jpg?semt=ais_hybrid&w=740&q=80" class="img-fluid rounded lazyload" alt="Team 1">
          <div class="p-3 text-center">
            <h6 class="fw-bold">Moin Ahmed</h6>
            <small>Founder & CEO</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-team">
          <img data-src="https://img.freepik.com/free-photo/front-view-business-woman-suit_23-2148603018.jpg?semt=ais_hybrid&w=740&q=80" class="img-fluid rounded lazyload" alt="Team 2">
          <div class="p-3 text-center">
            <h6 class="fw-bold">Anju Rahman</h6>
            <small>Co-Founder & Director</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-team">
          <img data-src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcSksG4mm4xFN-Ufeaf1ZZ8ixWe2k4aZknK1MQ&s" class="img-fluid rounded lazyload" alt="Team 3">
          <div class="p-3 text-center">
            <h6 class="fw-bold">Rahim Uddin</h6>
            <small>Program Manager</small>
          </div>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card-team">
          <img data-src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRBwgu1A5zgPSvfE83nurkuzNEoXs9DMNr8Ww&s" class="img-fluid rounded lazyload" alt="Team 4">
          <div class="p-3 text-center">
            <h6 class="fw-bold">Sara Begum</h6>
            <small>Finance & Admin</small>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- IMPACT -->
<section class="py-5">
  <div class="container text-center fade-in">
    <h2 class="section-title mb-4">Our Impact</h2>
    <div class="row g-4">
      <div class="col-md-3">
        <div class="bg-white p-4 rounded shadow">
          <div class="impact-number">25,000+</div>
          <p>Lives Impacted</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="bg-white p-4 rounded shadow">
          <div class="impact-number">5+</div>
          <p>Years of Service</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="bg-white p-4 rounded shadow">
          <div class="impact-number">50+</div>
          <p>Active Programs</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="bg-white p-4 rounded shadow">
          <div class="impact-number">100%</div>
          <p>Transparent Donations</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA -->
<section class="py-5 text-center fade-in">
  <div class="container">
    <a href="{{ route('donation') }}" class="btn btn-donate btn-lg">Support Our Mission</a>
  </div>
</section>
@endsection

@push('js')
<script>

</script>

@endpush