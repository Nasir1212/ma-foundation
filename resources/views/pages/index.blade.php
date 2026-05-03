@extends('layouts.app')
@section('title', 'Home - M&A Foundation')
@push('css')
<style>



</style>
@endpush
@section('content')

<!-- HERO -->
<section class="hero text-center ">
    <div class="container _text_light">
        <h1 class=" fw-bold _text_light">Together, We Can End Poverty</h1>
        <p class="lead mt-3 _text_light text-center">Join us in delivering hope and dignity through Zakat, charity, and humanitarian support.</p>
        <a href="{{ route('donation') }}" class="btn btn-warning btn-lg mb-2  animate__animated animate__fadeInUp animate__delay-1s">Donate Now</a>
        <a href="{{ route('programs') }}" class="btn btn-outline-light btn-lg mb-2 animate__animated animate__fadeInUp animate__delay-1s">Our Programs</a>
    </div>
</section>



<!-- ABOUT -->
<section id="about" class="py-5 bg-light  reveal">
    <div class="container text-center fade-in">
        <h2 class="section-title mb-3">Who We Are</h2>
        <p class="col-lg-8 mx-auto"> Moinuddin & Anjuman Foundation is a non-profit humanitarian organization dedicated to collecting and distributing Zakat, poverty relief funds and charitable donations with transparency and compassion. We focus on sustainable change that improves lives and communities.</p>
    </div>
</section>

<section class="py-5 bg-light reveal">
  <div class="container text-center">
    <h2 class="section-title mb-4">Trust & Transparency</h2>

    <div class="row g-4">
      <div class="col-md-3">
        <div class="p-4 bg-white shadow rounded">
          <i class="bi bi-patch-check-fill fs-1 text-success"></i>
          <h6 class="fw-bold mt-2">Registered NGO</h6>
          <p class="small mb-0">Government approved & verified</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="p-4 bg-white shadow rounded">
          <i class="bi bi-shield-lock-fill fs-1 text-success"></i>
          <h6 class="fw-bold mt-2">100% Secure</h6>
          <p class="small mb-0">Safe & encrypted donations</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="p-4 bg-white shadow rounded">
          <i class="bi bi-journal-check fs-1 text-success"></i>
          <h6 class="fw-bold mt-2">Transparent Reports</h6>
          <p class="small mb-0">Audit & impact reporting</p>
        </div>
      </div>

      <div class="col-md-3">
        <div class="p-4 bg-white shadow rounded">
          <i class="bi bi-people-fill fs-1 text-success"></i>
          <h6 class="fw-bold mt-2">10,000+ Donors</h6>
          <p class="small mb-0">Trusted nationwide</p>
        </div>
      </div>
    </div>
  </div>
</section>

<section class="py-5 reveal">
  <div class="container">
    <h2 class="section-title text-center mb-5 _text_violet">How Your Donation Works</h2>

    <div class="row g-4 text-center">
      <div class="col-md-3">
        <i class="bi bi-wallet2 fs-1 text-success"></i>
        <h6 class="fw-bold mt-3 ">You Donate</h6>
        <p class="text-center">Select fund & donate securely</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-diagram-3-fill fs-1 text-success"></i>
        <h6 class="fw-bold mt-3">Fund Allocation</h6>
        <p class="text-center">Funds allocated based on need</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-house-heart-fill fs-1 text-success"></i>
        <h6 class="fw-bold mt-3">Implementation</h6>
        <p class="text-center">Our team delivers support</p>
      </div>

      <div class="col-md-3">
        <i class="bi bi-bar-chart-fill fs-1 text-success"></i>
        <h6 class="fw-bold mt-3">Impact Report</h6>
        <p class="text-center">Transparent usage reports</p>
      </div>
    </div>
  </div>
</section>



<!-- DONATION HERO SECTION -->
<section id="donation-hero" class="py-5 reveal">
  <div class="container">
    <div class="row align-items-center shadow rounded overflow-hidden">

      <!-- LEFT IMAGE -->
      <div class="col-md-6 p-0">
        <div class="donation-image h-100"></div>
      </div>

      <!-- RIGHT FORM -->
      <div class="col-md-6 p-4 p-md-5 bg-white">
        <h2 class="section-title mb-2">Make a Donation</h2>
        <p class="text-muted mb-4">Your support can change lives today.</p>
<form action="{{route('donation')}}">
        <!-- AMOUNT BUTTONS -->
          <div class="mb-3">
        <label class="form-label">Currency</label>
        <select id="currency" name="currency" class="form-select">
          <option value="USD">USD ($)</option>
          <option value="BDT">BDT (৳)</option>
          <option value="EUR">EUR (€)</option>
        </select>
      </div>
        <label class="fw-semibold mb-2">Select Amount</label>
        <div class="d-flex flex-wrap gap-2 mb-3">
          <button type="button" class="btn btn-outline-success amount-btn" data-amount="50">50</button>
          <button type="button" class="btn btn-outline-success amount-btn" data-amount="100">100</button>
          <button type="button" class="btn btn-outline-success amount-btn" data-amount="250">250</button>
          <button type="button" class="btn btn-outline-success amount-btn" data-amount="500">500</button>
          <button type="button" class="btn btn-outline-success amount-btn" data-amount="1000">1000</button>
        </div>

        <!-- CUSTOM AMOUNT -->
        <div class="mb-3">
          <label class="fw-semibold">Or Enter Custom Amount</label>
          <input type="number" id="donationAmount" name="amount" class="form-control"
                 placeholder="Enter amount ">
        </div>

        

        <!-- DONATION PURPOSE -->
        <div class="mb-4">
          <label class="fw-semibold">Donation Purpose</label>
          <select class="form-select" name="purpose">
            <option selected disabled>Select purpose</option>
           @foreach($purposes as $purpose)
            <option value="{{ $purpose->id }}">
                {{ $purpose->purpose_name }}
            </option>
        @endforeach
          </select>
        </div>

        <!-- SUBMIT -->
        <button class="btn btn-donate btn-lg w-100">
          Proceed to Donate
        </button>
        </form>
      </div>

    </div>
  </div>
</section>






<!-- OUR FUNDS -->
<section id="funds" class="py-5 reveal">
    <div class="container">
        <h2 class="section-title text-center mb-5">Our Funds</h2>
        <div class="row g-4">

            <div class="col-md-4">
                <div class="card card-custom p-4 text-center">
                    <div class="mb-3"><i class="bi bi-currency-exchange fs-1 text-success"></i></div>
                    <h5 class="fw-semibold">Zakat Fund</h5>
                    <p>Supporting poor families, orphans, widows and emergency medical cases.</p>
                    <a href="{{ route('donation') }}" class="btn btn-donate">Donate Zakat</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom p-4 text-center">
                    <div class="mb-3"><i class="bi bi-hand-thumbs-up fs-1 text-success"></i></div>
                    <h5 class="fw-semibold">Poverty Relief Fund</h5>
                    <p>Food distribution, shelter assistance and livelihood programs.</p>
                    <a href="#donate" class="btn btn-donate">Support Now</a>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-custom p-4 text-center">
                    <div class="mb-3"><i class="bi bi-heart-fill fs-1 text-success"></i></div>
                    <h5 class="fw-semibold">General Donation</h5>
                    <p>Education, healthcare, disaster relief and community development.</p>
                    <a href="{{ route('donation') }}" class="btn btn-donate">Donate</a>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- IMPACT STATS -->
<section class="py-5 text-center reveal">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-3">
                <h3 class="fw-bold">25,000+</h3>
                <p>Lives Impacted</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">5+ Years</h3>
                <p>Humanitarian Work</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">100%</h3>
                <p>Secure & Transparent</p>
            </div>
            <div class="col-md-3">
                <h3 class="fw-bold">50+</h3>
                <p>Active Programs</p>
            </div>
        </div>
    </div>
</section>

<!-- PROGRAMS -->
<section id="programs" class="py-5 bg-light reveal">
    <div class="container">
        <h2 class="section-title text-center mb-4">Our Programs</h2>
        <div class="row g-4 text-center">

            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm">
                    <h5 class="fw-semibold">Education Support</h5>
                    <p>Empowering children with tools to learn and thrive.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm">
                    <h5 class="fw-semibold">Medical & Eye Care</h5>
                    <p>Health support for families and vulnerable individuals.</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="p-4 border rounded shadow-sm">
                    <h5 class="fw-semibold">Food & Shelter Aid</h5>
                    <p>Feeding the hungry and housing the needy.</p>
                </div>
            </div>

        </div>
    </div>
</section>


<section class="py-5 bg-light reveal">
  <div class="container">
    <h2 class="section-title text-center mb-4">What People Say</h2>

    <div class="row g-4">
      <div class="col-md-4">
        <div class="bg-white p-4 shadow rounded">
          <p>“My daughter received medical treatment through M&A Foundation.”</p>
          <h6 class="fw-bold mb-0">Rahima Begum</h6>
          <small>Khulna</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="bg-white p-4 shadow rounded">
          <p>“Your zakat changed our life. Allah bless this foundation.”</p>
          <h6 class="fw-bold mb-0">Abdul Karim</h6>
          <small>Rangpur</small>
        </div>
      </div>

      <div class="col-md-4">
        <div class="bg-white p-4 shadow rounded">
          <p>“Very transparent and trustworthy organization.”</p>
          <h6 class="fw-bold mb-0">Donor</h6>
          <small>Dhaka</small>
        </div>
      </div>
    </div>
  </div>
</section>


<section class="py-5 text-center reveal">
  <div class="container">
    <h2 class="section-title mb-4">See Our Work in Action</h2>

    <div class="ratio ratio-16x9 shadow rounded overflow-hidden video-container">

   <iframe src="https://www.youtube.com/embed/TqhNILVX8IE?si=_d_4MtoLnJJwRBxE&amp;controls=0" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; web-share" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen></iframe>


    </div>
  </div>
</section>


<!-- STORIES SLIDER -->
<section id="stories" class="py-5 reveal">
  <div class="container">
    <h2 class="section-title text-center mb-4">Stories of Change</h2>

    <div class="swiper storiesSwiper">
      <div class="swiper-wrapper">

        <!-- Slide 1 -->
        <div class="swiper-slide">
          <div class="story-card">
            <img  loading="lazy" src="https://images.unsplash.com/photo-1509099836639-18ba1795216d?auto=format&fit=crop&w=1200&q=80"
                 class="img-fluid w-100">
            <div class="p-3">
              <h6 class="fw-bold">Brighter Future for Children</h6>
              <p>Transforming community life through education and nutrition programs.</p>
              <a href="#" class="text-success">Read More →</a>
            </div>
          </div>
        </div>

        <!-- Slide 2 -->
        <div class="swiper-slide">
          <div class="story-card">
            <img  loading="lazy" src="https://images.unsplash.com/photo-1576765607924-3f7b8410a787?auto=format&fit=crop&w=1200&q=80"
                 class="img-fluid w-100">
            <div class="p-3">
              <h6 class="fw-bold">Healthcare & Emergency Support</h6>
              <p>Providing healthcare access to rural and low-income families.</p>
              <a href="#" class="text-success">Read More →</a>
            </div>
          </div>
        </div>

        <!-- Slide 3 -->
        <div class="swiper-slide">
          <div class="story-card">
            <img  loading="lazy" src="https://images.unsplash.com/photo-1507537297725-24a1c029d3ca?auto=format&fit=crop&w=1200&q=80"
                 class="img-fluid w-100">
            <div class="p-3">
              <h6 class="fw-bold">Shelter & Disaster Aid</h6>
              <p>Emergency relief and shelter support during crises.</p>
              <a href="#" class="text-success">Read More →</a>
            </div>
          </div>
        </div>

      </div>

      <!-- Navigation -->
      <div class="swiper-button-next"></div>
      <div class="swiper-button-prev"></div>

      <!-- Pagination -->
      <div class="swiper-pagination"></div>
    </div>

  </div>
</section>

<!-- EMERGENCY APPEAL SECTION -->

<section class="emergency-section text-white text-center reveal">
  <div class="overlay"></div>

  <div class="container position-relative py-5">
    <span class="badge bg-danger mb-3 fs-6 px-3 py-2">URGENT</span>

    <h2 class="fw-bold display-6 mb-3 _text_light">
      🚨 Emergency  Relief Appeal
    </h2>

    <p class="lead col-lg-8 mx-auto mb-4 _text_light">
     Emergency Relief Application
Apply for Food, Shelter & Medical Assistance.
    </p>

    <a href="{{ route('appeal') }}" class="btn btn-donate btn-lg px-5">
      Appeal Now to Save Lives
    </a>
  </div>
</section>



<!-- FAQ SECTION -->
<section id="faq" class="py-5 reveal">
  <div class="container">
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
    <div class="container">
        <h2 class="section-title">Support Our Mission</h2>
        <p>Your donation can bring dignity and hope to someone in need.</p>
        <a href="{{ route('donation') }}" class="btn btn-donate btn-lg">Donate Now</a>
    </div>
</section>

<!-- NEWSLETTER SECTION -->
<section class="py-5 text-white"
  style="background:linear-gradient(rgba(15 157 88 / 25%),rgba(var(--violet-rgb), 0.90)),
  url('https://images.unsplash.com/photo-1526256262350-7da7584cf5eb') center/cover fixed no-repeat;">
  
  <div class="container">
    <div class="row align-items-center">
      
      <!-- LEFT CONTENT -->
      <div class="col-lg-6 mb-4 mb-lg-0 _text_light">
        <h2 class="fw-bold">Stay Connected With Our Mission</h2>
        <p class="lead _text_light">
          Subscribe to receive updates about emergency appeals, impact stories,
          upcoming events, and opportunities to make a difference.
        </p>

        <ul class="list-unstyled mt-3 ">
          <li  class="_text_light">✔ Emergency alerts & appeals</li>
          <li class="_text_light">✔ Transparency reports</li>
          <li class="_text_light">✔ Volunteer & event updates</li>
        </ul>
      </div>

      <!-- RIGHT FORM -->
      <div class="col-lg-5 offset-lg-1">
        <div class="bg-white text-dark p-4 rounded shadow">
          <h5 class="fw-bold mb-3">Join Our Newsletter</h5>

          <form method="POST" action="{{ route('newsletter.subscribe') }}">
            @csrf

            <input type="text" name="name" class="form-control mb-3"
              placeholder="Your Name" required>

            <input type="email" name="email" class="form-control mb-3"
              placeholder="Email Address" required>

            <button class="btn btn-success w-100 btn-lg" type="submit">
              Subscribe Now
            </button>

            <small class="text-muted d-block mt-2">
              We respect your privacy. No spam ever.
            </small>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>


@endsection

@push('js')
<script>


    const currencySelect = document.getElementById('currency');
    const amountInput = document.getElementById('donationAmount');
    const amountButtons = document.querySelectorAll('.amount-btn');
    const usdAmountArr = [];
    let lastUsdValue = 50; 

    currencySelect.addEventListener('change', function() {
      console.log(`Currency changed to: ${this.value}`);
        const selectedCurrency = this.value;

       // কারেন্সি সিলেক্ট করার সাথে সাথে আপনার লারাভেল রাউটে হিট হবে
        fetch('{{ route('get_rates') }}')
            .then(response => response.json())
            .then(rates => {
            
                if (rates[selectedCurrency]) {
                    const rate = rates[selectedCurrency];
                    amountInput.value = Math.round (lastUsdValue * rate);
                    if(usdAmountArr.length == 0){
                         amountButtons.forEach((button , index) => {
                        const usdAmount = button.getAttribute('data-amount');
                      usdAmountArr.push(usdAmount);
                    });

                    }
                    amountButtons.forEach((button , index) => {

                        
                        const convertedBtnAmount = Math.round (usdAmountArr[index] * rate);
                        button.textContent = convertedBtnAmount;
                       button.setAttribute('data-amount', convertedBtnAmount);
                    });
                    console.log(`Updated to ${selectedCurrency}: ${convertedAmount}`);
                }
            })
            .catch(error => console.error('Error fetching rates:', error));
    });

</script>
@endpush