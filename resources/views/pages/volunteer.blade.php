@extends('layouts.app')

@section('title', 'Volunteer - M&A Foundation')
@push('css')
<style>

@media (max-width: 575.98px) {
  .final-cta h2{
    font-size: 20px;
 }

  .final-cta p{
    font-size: 12px;
    font-weight: bold;
  }
 
}

</style>
@endpush

@section('content')

<!-- HERO SECTION -->
<section class=" text-white text-center fade-in"
  style="background:linear-gradient(rgba(0,0,0,.6),rgba(15 157 88 / 46%)),
  url('https://images.unsplash.com/photo-1509099836639-18ba1795216d') center/cover fixed no-repeat;padding:120px 0;">
  <div class="container">
    <h1 class="fw-bold _text_light">Join Us as a Volunteer</h1>
    <p class="lead col-lg-8 mx-auto _text_light text-center">
      Be part of a movement that transforms compassion into action.
    </p>
    <a href="#volunteer-form" class="btn btn-light btn-lg mt-3">
      Become a Volunteer
    </a>
  </div>
</section>

<!-- WHY VOLUNTEER -->
<section class="py-5">
  <div class="container text-center fade-in">
    <h2 class="fw-bold mb-4">Why Volunteer With Us?</h2>
    <div class="row g-4">
      <div class="col-md-4">
        <h5>🤝 Make Real Impact</h5>
        <p>Support communities through food, shelter, education, and medical aid.</p>
      </div>
      <div class="col-md-4">
        <h5>🚀 Grow Leadership</h5>
        <p>Gain experience, teamwork skills, and social leadership exposure.</p>
      </div>
      <div class="col-md-4">
        <h5>🌱 Incubate Change</h5>
        <p>Turn grassroots ideas into scalable humanitarian solutions.</p>
      </div>
    </div>
  </div>
</section>

<!-- OPPORTUNITIES -->
<section class="py-5 bg-light">
  <div class="container fade-in">
    <h2 class="fw-bold mb-4 text-center">Volunteer Opportunities</h2>

    <div class="row g-4">
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h5>🆘 Emergency Relief</h5>
          <p class="small">Flood, disaster & crisis response support</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h5>📚 Education Support</h5>
          <p class="small">Teaching, mentoring & awareness programs</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h5>🏥 Medical Assistance</h5>
          <p class="small">Health camps & patient coordination</p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="card h-100 shadow-sm text-center p-3">
          <h5>📢 Media & Outreach</h5>
          <p class="small">Campaigns, content & fundraising</p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- TESTIMONIALS -->
<section class="py-5">
  <div class="container fade-in">
    <h2 class="fw-bold mb-4 text-center">Volunteer Stories</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <p>
            “Volunteering here gave me purpose and real connection with people in need.”
          </p>
          <strong>— Ayesha Rahman</strong>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <p>
            “This foundation turns small efforts into massive impact.”
          </p>
          <strong>— Mahmud Hasan</strong>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card h-100 shadow-sm p-3">
          <p>
            “I learned leadership, teamwork, and humanity.”
          </p>
          <strong>— Nusrat Jahan</strong>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- VOLUNTEER FORM -->
<section class="py-5 bg-light" id="volunteer-form">
  <div class="container fade-in">
    <div class="row">
    <div class="col-sm-12 col-md-12 col-lg-2"></div>
    <div class="col-sm-12 col-md-12 col-lg-8">
      <div class="card shadow-sm p-4 rounded">
     <h2 class="mb-3">Volunteer Application Form</h2>
      <p class="text-muted">Please fill out this form as completely as possible.</p>

      <form method="post" action="{{ route('volunteer.store') }}">
@csrf
        <!-- Personal Information -->
        <h5 class="mt-4">Personal Information</h5>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">First Name *</label>
            <input type="text" class="form-control" name="first_name" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Last Name *</label>
            <input type="text" class="form-control" name="last_name" required>
          </div>
        </div>

         <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Phone *</label>
            <input type="tel" class="form-control" name="phone" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Email *</label>
            <input type="email" class="form-control" name="email" required>
          </div>
        </div>

        <div class="row">
          
          <div class="col-md-4 mb-3">
            <label class="form-label">Birth Day *</label>
            <input type="number" class="form-control" name="birth_day" placeholder="DD" required>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Birth Month *</label>
            <input type="number" class="form-control" name="birth_month" placeholder="MM" required>
          </div>
          <div class="col-md-4 mb-3">
            <label class="form-label">Birth Year *</label>
            <input type="number" class="form-control" name="birth_year" placeholder="YYYY" required>
          </div>
        </div>
        
        <!-- Address  -->
        <h5 class="mt-4">Address *</h5>
        <div class="mb-3">
          <label class="form-label">Street Address *</label>
          <input type="text" class="form-control" name="address_1" required>
        </div>

          <div class="mb-3">
          <label class="form-label">Street Address 2 *</label>
          <input type="text" class="form-control" name="address_2" required>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">City *</label>
            <input type="text" class="form-control" name="city" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">State *</label>
            <input type="text" class="form-control" name="state" required>
          </div>
        </div>

         <div class="row">
         
          <div class="col-md-6 mb-3">
            <label class="form-label">ZIP Code *</label>
            <input type="text" class="form-control" name="zip" required>
          </div>
        </div>

       

        <!-- Emergency Contact -->
        <h5 class="mt-4">Emergency Contact</h5>
        <p class="text-muted">In case of emergency, we will contact the following person:</p>
        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">First Name *</label>
            <input type="text" class="form-control" name="emergency_first_name" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Last Name *</label>
            <input type="text" class="form-control" name="emergency_last_name" required>
          </div>
        </div>

        <div class="row">
          <div class="col-md-6 mb-3">
            <label class="form-label">Phone *</label>
            <input type="tel" class="form-control" name="emergency_phone" required>
          </div>
          <div class="col-md-6 mb-3">
            <label class="form-label">Relationship *</label>
            <input type="text" class="form-control" name="relationship" required>
          </div>
        </div>

        <!-- Volunteer Roles -->
        <h4 class="mt-4">Volunteer Interests</h4>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="roles[]" value="Greeting Desk">
          <label class="form-check-label">Greeting & directing patrons</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="roles[]" value="Book Sorting">
          <label class="form-check-label">Sorting donated books</label>
        </div>

        <div class="form-check">
          <input class="form-check-input" type="checkbox" name="roles[]" value="Tech Support">
          <label class="form-check-label">1:1 Technical Support</label>
        </div>

  

        <!-- Notes -->
        <div class="mt-3">
          <label class="form-label">Anything else you'd like us to know?</label>
          <textarea class="form-control" rows="4" name="notes"></textarea>
        </div>

        <button type="submit" class="btn btn-success mt-4 px-5 d-flex justify-content-center mx-auto">
          Submit Application
        </button>

      </form>
      </div>
    </div>
    <div class="col-sm-12 col-md-12 col-lg-2"></div>
  </div>
  </div>
  
</section>


<!-- FINAL CTA -->
<section class="py-5 text-white text-center fade-in final-cta"
  style="background: var(--green); padding:80px 0;">
  <div class="container">
    <h2 class="fw-bold mb-3">Your Time Can Change Lives</h2>
    <p class="lead mb-4">
      Join our volunteer network and help build a better tomorrow.
    </p>
    <a href="#volunteer-form" class="btn btn-light btn-lg">
      Join Now
    </a>
  </div>
</section>

@endsection
