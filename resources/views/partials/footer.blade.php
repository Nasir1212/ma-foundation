<!-- FOOTER -->
<footer class=" text-light" >
  <div class="pt-5 pb-2" style="background-color: var(--pastel-lilac);">
  <div class="container fade-in">
    <div class="row">

      <div class="col-md-4 mb-3">
        <h5 class="fw-bold  _text_light ">About M&A Foundation</h5>
        <img class="img-fluid w-25"  src="{{asset('/assets/img/logo.png')}}" alt="">
        <p class="_text_light  " style="text-align: justify">Moin and Anju  Foundation is committed to empowering communities through education, healthcare, and social initiatives. Join us in making a positive impact.</p>
      </div>

      <!-- 1. Contact Info -->
      <div class="col-md-4 mb-3">
        <h5 class="fw-bold  _text_light">Contact Us</h5>
        <p class="mb-1 _text_light">📧 Email: <br>
            info@moinandanjufoundation.com
          <br>
       
          support@moinandanjufoundation.com

        </p>
        <p class="mb-1 _text_light">📞 Phone: +1-203-534-6163, <br>
              &nbsp;&nbsp; &nbsp;&nbsp; +1-203-536-8846</p>
        <p class="mb-1 _text_light">
          
          📍 Address: 1376 Chopsey Hill Road, <br>
         &nbsp;&nbsp; &nbsp;&nbsp;   Bridgeport,  CT,06606 USA
        </p>
      </div>

      <!-- 2. Quick Links -->
      <div class="col-md-2 mb-3 text-start">
        <h5 class="fw-bold _text_light">Quick Links</h5>
        <ul class="list-unstyled">

           <li><a href="{{ route('about-us') }}" class=" text-decoration-none {{ activeMenu('about-us') }}">About Us</a></li>          
          <li><a href="{{ route('programs') }}" class=" text-decoration-none {{ activeMenu('programs') }}">Programs</a></li>
          <li><a href="{{ route('privacy-policy') }}" class=" text-decoration-none {{ activeMenu('privacy-policy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('terms-conditions') }}" class=" text-decoration-none {{ activeMenu('terms-conditions') }}">Terms & Conditions</a></li>
          <li><a href="{{ route('donation-disclosure') }}" class=" text-decoration-none {{ activeMenu('donation-disclosure') }}">Donation Disclosure</a></li>
        </ul>
      </div>

      <!-- 3. Social Media -->
      <div class="col-md-2 mb-3  text-start">
        <h5 class="fw-bold _text_light">Follow Us</h5>
        <ul class="list-unstyled">
          <li><a href="#" class=" text-decoration-none me-3 "> <i class="bi bi-facebook fs-4 _text_light"></i> Facebook</a></li>
          <li><a href="#" class=" text-decoration-none me-3 "> <i class="bi bi-twitter fs-4 _text_light"></i> Twitter</a></li>
          <li><a href="#" class=" text-decoration-none me-3 "> <i class="bi bi-instagram fs-4 _text_light"></i> Instagram</a></li>
          <li><a href="#" class=" text-decoration-none"> <i class="bi bi-youtube fs-4 _text_light"></i> YouTube</a></li>
        </ul>
      
      </div>

    </div>

   
  </div>
  </div>
 <hr class="border-light footer_divider">
    <div class="text-center p-1 _text_light" style="background-color: var(--soft-violet);">
      &copy; {{ date('Y') }} M&A Foundation. All rights reserved.
  </div>
</footer>