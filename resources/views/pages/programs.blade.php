@extends('layouts.app')
@section('title', 'Programs & Activities - M&A Foundation')

@push('css')


<style>
  .project-card {
    border: 1px solid #ddd;
    border-radius: 8px;
    overflow: hidden;
    margin-bottom: 20px;
    box-shadow: 0 4px 8px rgba(0,0,0,0.05);
    transition: transform 0.2s;
  }
  .project-card:hover {
    transform: translateY(-5px);
  }
  .project-img {
    width: 100%;
    height: 200px;
    object-fit: cover;
  }
  .project-body {
    padding: 15px;
  }
  .donate-btn {
    background-color: #198754;
    color: white;
    border: none;
    border-radius: 5px;
    padding: 8px 15px;
    transition: background-color 0.2s;
  }
  .donate-btn:hover {
    background-color: #146c43;
    color: white;
  }

  .ongoing_project img {
   height: 250px;
   width:400px;
  }

</style>
  @endpush

@section('content')

<section class="py-5 text-white hero" >
  <div class="container">
    <h1 class="fw-bold text-white text-center">Our Programs & Activities</h1>
    <p class="lead mb-0 text-white text-center">
      See how M&A Foundation is making a difference through real actions
    </p>
  </div>
</section>

<!-- PROJECTS SECTION -->
<section class="py-5 ongoing_project" style="background:#f8f9fa;">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Ongoing Projects</h2>
      <p class="text-muted">Serving humanity since 2005</p>
    </div>

    <div class="row g-4">
{{-- 
      <!-- Project 1 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img style="" src="https://images.unsplash.com/photo-1609137144813-7d9921338f24?auto=format&fit=crop&w=200&q=80" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Chowdhury Para Mosque Donation</h5>
            <p class="card-text text-justify">
              Since 2005, every year BDT 5,000–10,000 is donated for mosque maintenance. 
              Additionally, BDT 1,000 is donated every month. This amount will be increased soon.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 2 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Cloth+Distribution" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Cloth Distribution Program</h5>
            <p class="card-text">
              Every year before Eid-ul-Fitr, Eid-ul-Azha and during Ramadan, Sharee and Lungi 
              are distributed among at least 100 elderly men and women. The number will increase gradually.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 3 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://images.unsplash.com/photo-1593113630400-ea4288922497?auto=format&fit=crop&w=200&q=80" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Orphan Feeding Program</h5>
            <p class="card-text">
              Every year at least 300 orphans are fed on the death anniversary of 
              Late Begum Noor Zahan Kamal. This number will be increased gradually.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 4 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Computer+Donation" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Computer Donation Program</h5>
            <p class="card-text">
              Started in 2005 to enhance IT education in high schools of Daudkandi Upazilla.
              Computers were first donated to Gouripur S A High School and later to Sadhardia High School.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 5 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Scholarship" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Late Begum Noor Zahan Kamal Scholarship</h5>
            <p class="card-text">
              Introduced in 2005. Initially 5 poor and meritorious students from each school 
              in Daudkandi Upazilla receive scholarships every year. Soon it will be increased to 10.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 6 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Senior+Benefit" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Senior Benefit Program</h5>
            <p class="card-text">
              Introduced in December 2006 to help elderly men and women 
              live a better and more dignified life.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 7 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Education+Support" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Education Support for Poor Students</h5>
            <p class="card-text">
              Annual donation program to support poor students with books and educational fees.
              This program is purely need-based and has no fixed donation amount.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 8 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Cow+Donation" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Need-Based Cow Donation Program</h5>
            <p class="card-text">
              A self-reliance program where cows are donated to active poor men and women 
              to improve their lifestyle through self-motivation.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 9 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Milad+Program" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Annual Milad Donation Program</h5>
            <p class="card-text">
              Every year 5–10 Mawlana from different districts are invited 
              to deliver speeches on the Holy Quran and Sunnah to raise religious awareness.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 10 -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Electric+Fan+Donation" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">Electric Fan Donation Program</h5>
            <p class="card-text">
              Started in 2007 at Puch Gasia Union High School. 
              15 electric fans were donated initially and the program will expand to all schools and colleges.
            </p>
          </div>
          <div class="card-footer bg-white border-0">
            <a href="#" class="btn btn-success w-100">Donate Now</a>
          </div>
        </div>
      </div>

      <!-- Project 10 -->
      --}}

    @foreach($ongoingProjects as $project)  
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="{{ asset('storage/'.$project->image) }}" class="card-img-top" alt="">
          <div class="card-body">
            <h5 class="card-title">{{ $project->title }}</h5>
            <p class="card-text">
             {{ $project->description }}
            </p>
          </div>
           @if($project->donatable)
          <div class="card-footer bg-white border-0">
            <a href="{{ route('donation') }}?purpose={{ $project->id }}" class="btn btn-success w-100">Donate Now</a>
          </div>
           @endif
        </div>
      </div>
@endforeach



      

    </div>
  </div>
</section>


<!-- FUTURE PROJECTS SECTION --> 


<section class="py-5">
  <div class="container">
    <div class="text-center mb-5">
      <h2 class="fw-bold">Future & Planned Projects</h2>
      <p class="text-muted">Projects planned for sustainable development and empowerment</p>
    </div>

    <div class="row g-4">

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=School+Library" class="card-img-top" alt="">
          <div class="card-body">
            <h5>School Library Development</h5>
            <p>
              Donate money to buy books for establishing libraries in every school 
              in the Comilla Daudkandi area to improve students’ reading habits and education quality.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Fund+Generation" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Revenue & Fund Generation Projects</h5>
            <p>
              Create sustainable revenue and fund generation through different income-based projects
              to support long-term charitable activities.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Small+Business+Support" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Poor People Empowerment Program</h5>
            <p>
              Provide money and training for poor men and women so they can start small businesses
              and live independently with dignity.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Farming+Project" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Fish, Chicken & Cow Farming Projects</h5>
            <p>
              Establish farming projects to engage people in productive work
              and generate sustainable income opportunities.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Free+Pharmacy" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Late Begum Noor Zahan Kamal Thattabhaw Chikhitsalay</h5>
            <p>
              Establish a free village pharmacy for poor and needy people, providing
              completely free medical services prescribed by registered doctors.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Vocational+Training" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Md. Kamaluddin Sarker Vocational Training School</h5>
            <p>
              Open a technical school or college in Chowdhury Para to empower unemployed
              and uneducated people with practical skills.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Orphanage" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Orphanage House</h5>
            <p>
              Establish an orphanage named Late Begum Noor Zahan Kamal
              to provide shelter, care and education for orphan children.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Women+Shelter" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Women Training School & Shelter</h5>
            <p>
              Establish Late Begum Noor Zahan Kamal House for destitute women
              (widows, abandoned women and their children) to empower them financially.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Disabled+Support" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Support Center for Disabled People</h5>
            <p>
              Open Late Mrs Asgar Ali Sarker House for disabled people to provide shelter,
              skills training and income generation opportunities.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Night+School" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Night School for Elderly</h5>
            <p>
              Establish Late Asgar Ali Sarker Night School for uneducated elderly people
              to provide them with basic education.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Health+Awareness" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Health, Safety & Sanitation Awareness</h5>
            <p>
              Create awareness programs on health, hygiene, safety, morality
              and human values for a better and healthier society.
            </p>
          </div>
        </div>
      </div>

      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm">
          <img src="https://via.placeholder.com/400x220?text=Computer+Training" class="card-img-top" alt="">
          <div class="card-body">
            <h5>Computer Training Institute</h5>
            <p>
              Open basic and advanced computer training schools with minimum fees
              to provide quality IT education and employment opportunities.
            </p>
          </div>
        </div>
      </div>

    </div>

    <p class="text-center text-muted mt-4">
      And many more projects will be added in future as per need and situation.
    </p>

  </div>
</section>


<section class="py-5 bg-light">
  <div class="container">

    <div class="text-center mb-5">
      <h2 class="fw-bold">Our Recent Work</h2>
      <p class="text-muted">
        Activities and donations carried out by MA Foundation
      </p>
    </div>

    <div class="row g-4">

      <!-- Activity Card -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img ‍style="object-fit: cover;" src="https://images.unsplash.com/photo-1551218808-94e220e084d2?q=80&auto=format&fit=crop&w=400&h=270" class="card-img-top" alt="Food Distribution">
          <div class="card-body">
            <h5 class="fw-semibold">Food Distribution Program</h5>
            <p class="text-muted small mb-2">
              📍 Dhaka, Bangladesh <br>
              📅 March 2025
            </p>
            <p class="text-muted">
              MA Foundation distributed food packages to underprivileged families
              during Ramadan.
            </p>
          </div>
        </div>
      </div>

      <!-- Activity Card -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="https://images.unsplash.com/photo-1584515933487-779824d29309" class="card-img-top" alt="Medical Aid">
          <div class="card-body">
            <h5 class="fw-semibold">Medical Assistance</h5>
            <p class="text-muted small mb-2">
              📍 Chattogram <br>
              📅 February 2025
            </p>
            <p class="text-muted">
              Financial support provided for medical treatment of poor patients.
            </p>
          </div>
        </div>
      </div>

      <!-- Activity Card -->
      <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm border-0">
          <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f" class="card-img-top" alt="Donation">
          <div class="card-body">
            <h5 class="fw-semibold">Educational Donation</h5>
            <p class="text-muted small mb-2">
              📍 Sylhet <br>
              📅 January 2025
            </p>
            <p class="text-muted">
              Books and financial aid provided to madrasa and school students.
            </p>
          </div>
        </div>
      </div>

    </div>
  </div>
</section>


<section class="py-5 text-center text-white" style="background:#1B8E4B;">
  <div class="container">
    <h2 class="fw-bold mb-3 text-white">Support Our Activities</h2>
    <p class="mb-4 text-white">
      Your donation helps us continue these impactful programs.
    </p>
    <a href="{{ route('donation') }}" class="btn btn-light btn-lg">
      Donate Now
    </a>
  </div>
</section>

@endsection