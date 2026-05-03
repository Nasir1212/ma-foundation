@extends('layouts.app')

@section('title', 'Contact Us - M&A Foundation')

@section('content')
 
@push('css')
<style>
  /* .hero {
    background-image: url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=80') fixed center/cover no-repeat;
    position: relative;
    color: white;
    padding: 160px 0;
    text-align: center;
} */

/* .hero {
    background: linear-gradient(#a7b94954, rgb(15 157 88 / 18%)),
    url('https://images.unsplash.com/photo-1522202176988-66273c2fd55f?auto=format&fit=crop&w=1400&q=80') center / cover fixed no-repeat;
} */

.hero h1, .hero p { position: relative; z-index:1; }
.hero h1 { font-size:3rem; font-weight:700; }
.hero p { font-size:1.25rem; margin-top:10px; }

.section-title { color:#1B8E4B; font-weight:700; margin-bottom:2rem; text-align:center; }

.card-contact {
    border:none;
    border-radius:12px;
    box-shadow:0 10px 25px rgba(0,0,0,0.1);
    padding:25px;
    margin-bottom:20px;
    transition:0.3s;
    background:white;
}
.card-contact:hover { transform: translateY(-5px); box-shadow:0 15px 35px rgba(0,0,0,0.15); }
.card-contact i { font-size:1.75rem; color:#1B8E4B; margin-right:15px; }

form input, form textarea {
    border-radius:10px;
    border:1px solid #ccc;
    padding:12px;
    transition:0.3s;
}
form input:focus, form textarea:focus { border-color:#1B8E4B; box-shadow:none; }
.btn-submit { background:#1B8E4B; color:#fff; border:none; padding:12px 30px; border-radius:30px; font-weight:600; transition:0.3s; }
.btn-submit:hover { background:#0b6e3f; }
</style>
@endpush

<!-- HERO -->
<section class="hero">
  <div class="container">
    <h1 class="animate__animated animate__fadeInDown text-white text-center">Contact Us</h1>
    <p class="animate__animated animate__fadeInUp text-white text-center text-center">Have questions or need assistance? Reach out to us directly.</p>
  </div>
</section>

<!-- CONTACT SECTION -->
<section class="py-5">
<div class="container">
  <div class="row g-5">

    <!-- Contact Info -->
    <div class="col-lg-5">
      <h2 class="section-title">Get in Touch</h2>
      <div class="card-contact d-flex align-items-start">
        <i class="bi bi-geo-alt-fill"></i>
        <div>
          <h6 class="fw-bold">Address</h6>
          <p>1376 Chopsey Hill Road, Bridgeport, CT, 06606 USA</p>
        </div>
      </div>
      <div class="card-contact d-flex align-items-start">
        <i class="bi bi-envelope-fill"></i>
        <div>
          <h6 class="fw-bold">Email</h6>
          <p>info@moinandanjufoundation.com</p>
        </div>
      </div>
      <div class="card-contact d-flex align-items-start">
        <i class="bi bi-telephone-fill"></i>
        <div>
          <h6 class="fw-bold">Phone</h6>
          <p>+1-203-534-6163</p>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="col-lg-7">
      <h2 class="section-title">Send Us a Message</h2>
     <form action="{{ route('contact.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <input type="text" name="name" class="form-control" placeholder="Your Name" required>
    </div>
    <div class="mb-3">
        <input type="email" name="email" class="form-control" placeholder="Your Email" required>
    </div>
    <div class="mb-3">
        <input type="text" name="subject" class="form-control" placeholder="Subject" required>
    </div>
    <div class="mb-3">
        <textarea name="message" class="form-control" rows="5" placeholder="Type your message here" required></textarea>
    </div>
    <div class="text-center">
        <button type="submit" class="btn btn-submit">Submit</button>
    </div>
</form>
    </div>

  </div>
</div>
</section>



{{-- <!-- GOOGLE MAP -->
<section class="py-5">
  <div class="container fade-in">
    <h2 class="section-title">Our Location</h2>
    <div class="ratio ratio-16x9 mt-4 fade-in-up">
      <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3651.902601784159!2d90.398571!3d23.810331!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3755b859ef3c1b01%3A0x820b3c8a4e3db7c4!2sDhaka%2C%20Bangladesh!5e0!3m2!1sen!2sus!4v1698373491613!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
    </div>
  </div>
</section> --}}


@endsection
@push('js')
    {{-- <script>
// Animate cards on scroll
function fadeInOnScroll() {
    const faders = document.querySelectorAll('.fade-in-up');
    const windowBottom = window.innerHeight;
    faders.forEach(fader => {
        const top = fader.getBoundingClientRect().top;
        if(top < windowBottom - 50){
            fader.classList.add('visible');
        }
    });
}
window.addEventListener('scroll', fadeInOnScroll);
window.addEventListener('load', fadeInOnScroll);

</script> --}}

@endpush

