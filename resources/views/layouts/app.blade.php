<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>@yield('title','MA Foundation | Zakat & Poverty Relief')</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<!-- Bootstrap CSS -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<!-- Bootstrap Icons -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
<!-- Swiper CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@500;600;700&family=Inter:wght@400;500&family=Hind+Siliguri:wght@500;600&family=Noto+Sans+Bengali:wght@400;500&display=swap" rel="stylesheet">

<link rel="stylesheet" href="{{ asset('assets/css/index.css') }}">
<link rel="shortcut icon" href="{{asset('/assets/img/logo.png')}}" type="image/x-icon">
<style>
  
.fade-in { opacity:0; transition:opacity 1s ease-in-out, transform 1s ease-in-out; transform: translateY(30px); }
.fade-in.visible { opacity:1; transform: translateY(0); }
.nav-link{
    color: white;
    font-weight: bold;
}
.active{
    color: var(--green) !important;
}

body {
  font-family: 'Inter', 'Noto Sans Bengali', sans-serif;
}

h1, h2, h3, h4 {
  font-family: 'Poppins', 'Hind Siliguri', sans-serif;
}


/* Extra small devices (phones) */
@media (max-width: 575.98px) { 

  .hero h1{
    font-size: 1.4rem !important;

  }

  .hero p {
    font-size: 1rem;
    line-height: 1.3;
    font-weight: bold;
}

  .sm_nav_item{
    /* margin-bottom: 10px; */
    border-bottom: 1px solid var(--soft-violet);
  }

   .sm_nav_item:last-child{
    border-bottom: none;
  }

  .sm_donation_btn{
    margin-top: 10px;
    width: 100% ;
    margin-bottom: 10px;
  }

  .sm_donation_btn a{
    display: block;
    text-align: center;
  }
}


/* Small devices (landscape phones) */
@media (min-width: 576px) and (max-width: 767.98px) { }

/* Medium devices (tablets) */
@media (min-width: 768px) and (max-width: 991.98px) { }

/* Large devices (desktops) */
@media (min-width: 992px) and (max-width: 1199.98px) { }

/* Extra large devices (large desktops) */
@media (min-width: 1200px) { }

.lang-link {
    text-decoration: none;
    font-weight: 600;
    color: #333;
    font-size: 14px;
    transition: 0.3s;
  }
  .lang-link:hover {
    color: #198754; /* আপনার ব্র্যান্ডের সবুজ রঙ */
  }

  
  /* গুগলের ডিফল্ট বার হাইড করা */
  .goog-te-banner-frame.skiptranslate { display: none !important; }
  body { top: 0px !important; }
/* পুরো উইজেট বক্সের ডিজাইন */
#google_translate_element {
    display: inline-block;
    padding: 5px;
}

/* গুগলের লোগো এবং টেক্সট হাইড করার জন্য */
.goog-logo-link, .goog-te-gadget span, .goog-te-banner-frame {
    display: none !important;
}

.goog-te-gadget {
    color: transparent !important;
    font-size: 0 !important;
}

/* সিলেক্ট বক্স বা বাটনটির স্টাইল */
.goog-te-gadget-simple {
    background-color: #ffffff !important;
    border: 1px solid #d1d5db !important; /* Tailwind gray-300 */
    padding: 8px 12px !important;
    border-radius: 8px !important;
    cursor: pointer !important;
    display: inline-flex !important;
    align-items: center !important;
    transition: all 0.3s ease;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
}

.goog-te-gadget-simple:hover {
    background-color: #f9fafb !important;
    border-color: #3b82f6 !important; /* Primary blue */
}

/* 'Select Language' লেখার স্টাইল */
.goog-te-menu-value span {
    color: #374151 !important; /* Dark gray */
    font-weight: 500 !important;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
    font-size: 14px !important;
}

/* গুগলের ছোট আইকনটি সরানোর জন্য */
.goog-te-gadget-icon {
    display: none !important;
}

/* মোবাইল রেসপনসিভ করার জন্য */
@media (max-width: 768px) {
    .goog-te-gadget-simple {
        width: 100%;
        justify-content: center;
    }
}


/* গুগল ব্যানার হাইড করার জন্য */
.goog-te-banner-frame.skiptranslate, 
.goog-te-banner-frame {
    display: none !important;
}

body {
    top: 0 !important;
}

/* ট্রান্সলেশনের পর গুগল বডি ট্যাগে যে 'top' প্রপার্টি যোগ করে সেটি রিমুভ করা */
.goog-te-spawn-frame {
    display: none !important;
}

/* মাউস হোভার করলে যে অরিজিনাল টেক্সট পপআপ আসে সেটি বন্ধ করতে */
#goog-gt-tt, .goog-te-balloon-frame {
    display: none !important;
}
.goog-text-highlight {
    background: none !important;
    box-shadow: none !important;
}

/* ১. গুগলের ডিফল্ট আইকন হাইড করা */
.goog-te-gadget-icon {
    display: none !important;
}

/* ২. আপনার কাস্টম Globe আইকন যোগ করা */
.goog-te-gadget-simple::before {
    content: "\f3ee lang"; /* এটি Bootstrap Globe আইকনের কোড */
    font-family: 'bootstrap-icons'; /* ফন্ট ফ্যামিলি */
    font-style: normal;
    font-weight: normal;
    font-variant: normal;
    text-transform: none;
    line-height: 1;
    vertical-align: middle;
    margin-right: 6px;
    color: black; /* আইকনের রঙ (সবুজ) */
    font-size: 16px;
}

/* ৩. ড্রপডাউন ডিজাইন সিম্পল রাখা */
.goog-te-gadget-simple {
    background-color: transparent !important;
    border: none !important;
    display: inline-flex !important;
    align-items: center !important;
    text-decoration: none !important;
}

.goog-te-menu-value span {
    color: #198754 !important; /* টেক্সট কালার */
    text-decoration: none !important;
}

.skiptranslate {
   display: none;
}

.VIpgJd-ZVi9od-xl07Ob-OEVmcd{
  display: block !important;
}

.skiptranslate.goog-te-gadget{
  display: block !important;
}
.hide{
  display: block !important;
}
</style>

@stack('css')
</head>
<body >
<div class="container-fluid p-3 " >
  
  <div class="toast-container position-fixed top-0 end-0 p-3">
  <div id="liveToast" class="toast align-items-center text-bg-success border-0"
       role="alert" aria-live="assertive" aria-atomic="true">
    <div class="d-flex">
      <div class="toast-body text-white fw-bold">
        {{ session('success') }}
      </div>
      <button type="button" class="btn-close btn-close-white me-2 m-auto"
              data-bs-dismiss="toast"></button>
    </div>
  </div>
</div>

  
{{-- <div id="pageLoader">
<div class="spinner"></div>
</div> --}}

<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg  fixed-top  mx-3 notranslate" >
    <div class="w-100">
    <div class="container-fluid" style="height: 35px; background-color: var(--soft-violet)  ;">
        <div class="d-flex justify-content-center align-items-center justify-content-lg-between   ">
        <div class="d-none d-md-block  d-lg-block">
            <span class="me-3"><i class="bi bi-telephone-fill me-1"></i> +1-203-534-6163</span>
            <span ><i class="bi bi-envelope-fill me-1 "></i> info@moinandanjufoundation.com</span>
        </div>

        <div class="d-none d-lg-flex justify-content-end">
            <a href="#" class="text-dark text-decoration-none me-3 "> <i class="bi bi-facebook fs-5"></i></a>
            <a href="#" class="text-dark text-decoration-none me-3 "> <i class="bi bi-twitter fs-5"></i></a>
            <a href="#" class="text-dark text-decoration-none me-3 "> <i class="bi bi-instagram fs-5"></i></a>
            <a href="#" class="text-dark text-decoration-none me-3"> <i class="bi bi-youtube fs-5"></i></a>

            
        </div>

        <div class="d-flex justify-content-end align-items-center ">
          
          @auth
          <a href="{{ route('profile') }}" class="nav-link text-success">
          Hi, {{ Auth::user()->name }}
          </a>
           &nbsp;|
          @else
          <a href="{{route('signin')}}" class="{{activeMenu('signin')}}"> <i class="bi bi-person-circle"></i> Sign in </a>
          &nbsp; | &nbsp;
          <a href="{{route('signup')}}" class="{{activeMenu('signup')}}"> <i class="bi bi-person-plus"></i> Sign up </a>
          &nbsp;  &nbsp;
          @endauth
       {{-- <div class="d-flex align-items-center lang-switcher">
    <i class="bi bi-globe me-2 text-dark"></i>
    <a href="javascript:void(0)" onclick="changeLanguage('en')" class="lang-link px-2">EN</a>
    <span class="text-muted">|</span>
    <a href="javascript:void(0)" onclick="changeLanguage('bn')" class="lang-link px-2">BN</a>
</div> --}}

<div id="google_translate_element" onclick="handle_lang_drop_down(this)" style="display: block;">
  {{-- <i class="bi bi-globe me-2 text-dark"></i> --}}
</div>
        </div>
        </div>
    </div>

    <div class="container-fluid d-lg-flex" style=" background-color: var(--pastel-lilac);">
      <div class="d-flex justify-content-between  align-items-center">
        <a class="navbar-brand fw-bold" href="{{ route('home') }}"> 
        <div class=""> 
        <img style="width: 50px;height:50px" src="{{asset('/assets/img/logo_1.png')}}" alt="">  
        </div> 
        </a>
         
        <button class="navbar-toggler" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        
       </div>
        <div class="collapse navbar-collapse " id="navbarNav">
            <ul class="navbar-nav ms-auto">
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('home') }}" href="{{ route('home') }}">Home</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('programs') }}" href="{{ route('programs') }}">Our Projects</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('faq') }}" href="{{ route('faq') }}">FAQ</a></li>

                <li class="nav-item sm_nav_item dropdown">
                <a class="nav-link dropdown-toggle text-dark {{ activeMenu('volunteer') }} {{ activeMenu('events') }} {{ activeMenu('donation') }} {{ activeMenu('member') }} {{ activeMenu('career') }}" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Get Involved
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('volunteer') }}" href="{{ route('volunteer') }}">Become a Volunteer</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('donation') }}" href="{{ route('donation') }}">Become a Donor</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('member') }}" href="{{ route('member') }}">Join as a Member</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('events') }}" href="{{ route('events') }}">  Events</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('career') }}" href="{{ route('career') }}">Career</a></li>

                </ul>
                </li>

                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('appeal') }}" href="{{ route('appeal') }}">Appeal  </a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('team') }}" href="{{ route('team') }}">Our Team</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('blogs') }}" href="{{ route('blogs') }}">Blogs</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('about-us') }}" href="{{ route('about-us') }}">About Us</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('contact-us') }}" href="{{ route('contact-us') }}">Contact Us</a></li>
                <li class="nav-item sm_nav_item sm_donation_btn "><a class=" btn btn-warning ms-2 {{ activeMenu('donation') }}"  href="{{ route('donation') }}">Donate Now</a></li>
            </ul>
        </div>
      
    </div>
    <div class="container-fluid" style="background: var(--green); height: 20px;">
     
    </div>
    </div>
</nav>

@if ($errors->any())
  <div class="alert alert-danger" style="margin-top: 8rem">
    <ul class="mb-0">
      @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
  </div>
@endif

@yield('content')

<!-- FOOTER -->
<footer class=" text-light " >
  <div class="pt-5 pb-2" style="background-color: var(--pastel-lilac);">
  <div class="container fade-in">
    <div class="row">

      <div class="col-md-4 mb-3">
        <h5 class="fw-bold  _text_light ">About M&A Foundation</h5>
        <img class="img-fluid w-25"  src="{{asset('/assets/img/logo.png')}}" alt="">
        <p class="_text_light  " style="text-align: justify"> Moinuddin & Anjuman Foundation is committed to empowering communities through education, healthcare, and social initiatives. Join us in making a positive impact.</p>
      </div>

      <!-- 1. Contact Info -->
      <div class="col-md-4 mb-3 notranslate">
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
      <div class="col-md-2 mb-3 text-start notranslate">
        <h5 class="fw-bold _text_light">Quick Links</h5>
        <ul class="list-unstyled">

           <li><a href="{{ route('about-us') }}" class=" text-decoration-none {{ activeMenu('about-us') }}">About Us</a></li>          
          <li><a href="{{ route('programs') }}" class=" text-decoration-none {{ activeMenu('programs') }}">Programs</a></li>
          <li><a href="{{ route('privacy-policy') }}" class=" text-decoration-none {{ activeMenu('privacy-policy') }}">Privacy Policy</a></li>
          <li><a href="{{ route('terms-conditions') }}" class=" text-decoration-none {{ activeMenu('terms-conditions') }}">Terms & Conditions</a></li>
          <li><a href="{{ route('donation') }}" class=" text-decoration-none {{ activeMenu('donation') }}">Donation</a></li>
          <li><a href="{{ route('donation-disclosure') }}" class=" text-decoration-none {{ activeMenu('donation-disclosure') }}">Donation Disclosure</a></li>
        </ul>
      </div>

      <!-- 3. Social Media -->
      <div class="col-md-2 mb-3  text-start">
        <h5 class="fw-bold _text_light">Follow Us notranslate</h5>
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
    <div class="text-center p-1 _text_light notranslate" style="background-color: var(--soft-violet);">
      &copy; {{ date('Y') }} M&A Foundation. All rights reserved.
  </div>
</footer>
</div>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.11.1/font/bootstrap-icons.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/vanilla-lazyload/17.8.3/lazyload.min.js"></script>
<script type="text/javascript" src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

<script src="{{ asset('assets/js/index.js') }}"></script>


  @if(session('success'))
<script>
  document.addEventListener('DOMContentLoaded', function () {
    let toastEl = document.getElementById('liveToast');
    let toast = new bootstrap.Toast(toastEl);
    toast.show();
  });
</script>
@endif

<script type="text/javascript">
function googleTranslateElementInit() {
  new google.translate.TranslateElement({
    pageLanguage: 'en', 
    includedLanguages: 'en,bn', // শুধুমাত্র ইংরেজি এবং বাংলা অপশন রাখার জন্য
    layout: google.translate.TranslateElement.InlineLayout.SIMPLE,
    autoDisplay: false
  }, 'google_translate_element');
}
// অতিরিক্ত স্ক্রিপ্ট যা টপ বার রিমুভ নিশ্চিত করবে
    (function() {
        var removeGoogleBar = function() {
            var googleFrame = document.getElementsByClassName('goog-te-banner-frame')[0];
            if (googleFrame) {
                googleFrame.parentNode.removeChild(googleFrame);
                document.body.style.top = '0px';
            }
        };
        // পেজ লোড এবং চেঞ্জ হওয়ার সময় চেক করবে
        window.addEventListener('load', removeGoogleBar);
        window.addEventListener('scroll', removeGoogleBar);
    })();

  



function handle_lang_drop_down(e){
//  let dropdown = document.getElementsByClassName("VIpgJd-ZVi9od-xl07Ob-OEVmcd")[0];
//     if (dropdown) {
//         dropdown.classList.toggle("hide");
//     }
//   console.log(document.getElementsByClassName("VIpgJd-ZVi9od-xl07Ob-OEVmcd")[0])
  document.getElementsByClassName("VIpgJd-ZVi9od-xl07Ob-OEVmcd")[0].display = 'none';
}

</script>

@stack('js')


</body>
</html>
