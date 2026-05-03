@extends('layouts.app')
@section('title', 'Emergency Assistance Appeal - M&A Foundation')

@push('css')
<style>
  label{
    color: black;
}

</style>
@endpush


@section('content')
<!-- HEADER -->
<section class=" hero ">
  <div class="container fade-in">
    <h1 class="display-5 fw-bold _text_light text-center ">🚨 Emergency Assistance Request</h1>
    <p class="lead mt-3 _text_light text-center">Apply for urgent support for families affected by floods or natural disasters.</p>
  </div>
</section>

<section>
  <div class="container-fluid p-0 mb-5">
    <div class="appeal-wrapper mx-auto reveal" style="max-width:1200px;">

      <div class="row g-0">

        <!-- INFO -->
        <div class="col-lg-12 appeal-info p-4 bg-light">
          <h2 class="section-title mb-4 text-center">Appeal for Emergency Assistance</h2>
          <p class="text-muted mb-3">
           M&A Foundation welcomes contributions—not only in times of disaster, but at any time throughout the year—and 100% of all funds collected go to disaster relief causes
</section>

<!-- FORM -->
<section class="py-5 reveal">
  <div class="container fade-in">
    <div class="form-section mx-auto" style="max-width:800px;">

      <p></p>

      <h2 class="section-title mb-4 text-center">Your Information</h2>
     <form method="POST"    action="{{ route('appeal.store') }}"     enctype="multipart/form-data">
      @csrf
        
        <!-- Personal Info -->
        <div class="mb-3">
          <label>Full Name *</label>
        <input type="text" name="full_name" class="form-control"
       value="{{ old('full_name') }}" required>
        </div>
        <div class="mb-3">
          <label>Father's / Husband's Name</label>
         <input type="text" name="guardian_name" class="form-control"
       value="{{ old('guardian_name') }}">
        </div>
        <div class="mb-3">
          <label>Mobile Number *</label>
       <input type="tel" name="mobile" class="form-control"
       value="{{ old('mobile') }}" required>
        </div>
        <div class="mb-3">
          <label>NID Number (Optional)</label>
          <input type="text" name="nid" class="form-control"
       value="{{ old('nid') }}">
        </div>
        <div class="mb-3">
          <label>Number of Family Members *</label>
          <input type="number" name="family_members" class="form-control"
       value="{{ old('family_members') }}" required>
        </div>

        <!-- Location -->
        <h5 class="mt-4 mb-3">Location & Disaster Information</h5>
        <div class="row g-3">
          <div class="col-md-6">
            <label>District *</label>
            <input type="text" name="district" class="form-control" placeholder="District" required>
          </div>
          <div class="col-md-6">
            <label>Sub-district / Upazila *</label>
            <input type="text" name="upazila" class="form-control" placeholder="Sub-district / Upazila" required>
          </div>
          <div class="col-md-6">
            <label>Union *</label>
            <input type="text" name="union" class="form-control" placeholder="Union" required>
          </div>
          <div class="col-md-6">
            <label>Village *</label>
            <input type="text" name="village" class="form-control" placeholder="Village" required>
          </div>
          <div class="col-md-6">
            <label>Type of Disaster *</label>
            <select name="disaster_type" class="form-select" required>
              <option value="">Select type</option>
              <option value="Flood">Flood</option>
              <option value="Cyclone">Cyclone</option>
              <option value="Fire">Fire</option>
              <option value="Other">Other</option>
            </select>
          </div>
          <div class="col-md-6">
            <label>Date of Disaster *</label>
<input type="date" name="disaster_date" class="form-control" required>
          </div>
        </div>

        <!-- Assistance -->
        <h5 class="mt-4 mb-3">Type of Assistance Required</h5>
        <div class="mb-3">
          <div class="form-check">
            <input class="form-check-input"  name="assistance[]" type="checkbox" value="Food" id="food">
            <label class="form-check-label" for="food">Food Assistance</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="assistance[]" type="checkbox" value="Shelter" id="shelter">
            <label class="form-check-label" for="shelter">Shelter / Housing</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="assistance[]" type="checkbox" value="Medical" id="medical">
            <label class="form-check-label" for="medical">Medical Support</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="assistance[]" type="checkbox" value="Water" id="water">
            <label class="form-check-label" for="water">Clean Water</label>
          </div>
          <div class="form-check">
            <input class="form-check-input" name="assistance[]" type="checkbox" value="Cash" id="cash">
            <label class="form-check-label" for="cash">Cash Assistance</label>
          </div>
        </div>

        <!-- Situation -->
        <div class="mb-3">
          <label>Briefly Describe Your Situation *</label>
         <textarea name="description" class="form-control" required>
{{ old('description') }}
</textarea>

        </div>

        <!-- Upload Proof -->
        <div class="mb-3">
          <label>Upload Proof / Images</label>
          <input type="file" name="images[]" class="form-control" multiple>
          <small class="text-muted">Photos of flood, shelter, or NID (Max 2MB per image)</small>
        </div>

        <!-- Declaration -->
        <div class="mb-3 form-check">
         <input type="checkbox" name="declaration" value="1" required>
          <label class="form-check-label" for="declaration">
            I confirm that the information provided is true and verifiable by the foundation.
          </label>
        </div>

        <!-- Submit -->
        <div class="text-center mt-4">
          <button type="submit" class="btn btn-appeal btn-lg">Submit Your Appeal</button>
        </div>

      </form>
    </div>
  </div>
</section>



<!-- FAQ SECTION -->
<section id="faq" class="py-5 reveal">
  <div class="container fade-in">
    <h2 class="section-title text-center mb-4">Frequently Asked Questions</h2>

    <div class="accordion accordion-flush" id="faqAccordion">

      <!-- Q1 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" type="button"
                  data-bs-toggle="collapse" data-bs-target="#faq1">
            What is Zakat and how do you distribute it?
          </button>
        </h2>
        <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Zakat is distributed strictly according to Islamic principles among
            the poor, orphans, widows, medical emergencies, and eligible beneficiaries.
          </div>
        </div>
      </div>

      <!-- Q2 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" type="button"
                  data-bs-toggle="collapse" data-bs-target="#faq2">
            Is my donation secure and transparent?
          </button>
        </h2>
        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes. We ensure 100% transparency and provide proper documentation
            and reports for all donations.
          </div>
        </div>
      </div>

      <!-- Q3 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" type="button"
                  data-bs-toggle="collapse" data-bs-target="#faq3">
            Can I choose a specific fund for my donation?
          </button>
        </h2>
        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            Yes, you can donate specifically to Zakat Fund, Poverty Relief,
            Education, Medical Aid, or General Donation.
          </div>
        </div>
      </div>

      <!-- Q4 -->
      <div class="accordion-item">
        <h2 class="accordion-header">
          <button class="accordion-button collapsed fw-semibold" type="button"
                  data-bs-toggle="collapse" data-bs-target="#faq4">
            How can I contact M&A Foundation?
          </button>
        </h2>
        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
          <div class="accordion-body">
            You can contact us via email, phone, or visit our office in Dhaka.
            All details are available in the footer section.
          </div>
        </div>
      </div>

    </div>
  </div>
</section>




<!-- DONATE CTA -->
<section id="donate" class="py-5 text-center bg-light reveal">
    <div class="container fade-in">
        <h2 class="section-title">Support Our Mission</h2>
        <p class="text-center">Your donation can bring dignity and hope to someone in need.</p>
        <a href="{{ route('donation') }}" class="btn btn-donate btn-lg">Donate Now</a>
    </div>
</section>

@endsection