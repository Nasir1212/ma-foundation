<!-- NAVBAR -->

<nav class="navbar navbar-expand-lg  fixed-top  mx-3" >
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
            <a href="{{route('signin')}}" class="{{activeMenu('signin')}}"> <i class="bi bi-person-circle"></i> Sign in </a>
            &nbsp; | &nbsp;
            <a href="{{route('signup')}}" class="{{activeMenu('signup')}}"> <i class="bi bi-person-plus"></i> Sign up </a>
            &nbsp;  &nbsp;
            <a href="" class="text-dark text-decoration-none me-3"> <i class="bi bi-globe fs-7"></i>  বাংলা </a>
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
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('faq') }}" href="{{ route('faq') }}">FAQ</a></li>

                <li class="nav-item sm_nav_item dropdown">
                <a class="nav-link dropdown-toggle text-dark {{ activeMenu('volunteer') }} {{ activeMenu('events') }}" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                Get Involved
                </a>
                <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('volunteer') }}" href="{{ route('volunteer') }}">Volunteer</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('events') }}" href="{{ route('events') }}">Events</a></li>
                <li class="nav-item sm_nav_item"><a class="nav-link text-dark {{ activeMenu('career') }}" href="{{ route('career') }}">
                Career</a></li>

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
