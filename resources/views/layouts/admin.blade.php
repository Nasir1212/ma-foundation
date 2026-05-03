
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title','Admin Dashboard') | M&A Foundation</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<link rel="shortcut icon" href="{{asset('/assets/img/logo.png')}}" type="image/x-icon">
    <style>
        :root{ --sidebar-width:250px; }
        body{background:#f4f6fa;min-height:100vh;}

        /* SIDEBAR */
        .sidebar{
            width:var(--sidebar-width);
            position:fixed;top:0;left:0;bottom:0;
            padding:1rem .75rem;
            background:#0a3a72;color:#fff;
            transition:.3s;z-index:100;
        }
        .sidebar .nav-link{color:#e9eef7;font-size:.92rem;margin-bottom:4px}
        .sidebar .nav-link.active{background:rgba(255,255,255,.15);border-radius:8px}

        @media(max-width:991px){
            .sidebar{transform:translateX(-100%)}
            .sidebar.show{transform:translateX(0)}
        }

        /* MAIN */
        .main{margin-left:var(--sidebar-width);padding:1.5rem}
        @media(max-width:991px){.main{margin-left:0}}

        .topbar{background:#fff;padding:.8rem 1rem;border-radius:10px;margin-bottom:1rem}
        .card{border-radius:12px}

        .overlay{
            position:fixed;inset:0;
            background:rgba(0,0,0,.4);
            display:none;z-index:50;
        }
        .overlay.show{display:block}

        .sidebar .dropdown-menu{border-radius:6px}
    </style>

    @stack('css')
</head>
<body>

<div id="overlay" class="overlay"></div>

<aside id="sidebar" class="sidebar">
    <a class="text-white text-decoration-none" href="{{route('admin.dashboard')}}">
    <div class="text-center mb-4">
        <div class="fw-bold fs-5 text-uppercase">M&A Foundation</div>
        <small style="opacity:.8">Control Panel</small>
    </div>
    </a>

    <nav class="nav flex-column">

        <a href="{{ route('admin.dashboard') }}"
           class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active':'' }}">
            <i class="bi bi-grid-1x2-fill me-2"></i> Dashboard
        </a>

        {{-- <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-heart-fill me-2"></i> Donors
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="#"><i class="bi bi-list-ul me-2"></i>All Donors</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-plus-lg me-2"></i>Add Donor</a></li>
            </ul>
        </div> --}}

        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-cash-stack me-2"></i> Donations
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.donations.index') }}"><i class="bi bi-wallet2 me-2"></i>All Donations</a></li>
                <li><a class="dropdown-item" href="#"><i class="bi bi-clock-history me-2"></i>Pending</a></li>
                <li><a class="dropdown-item" href="{{route('admin.purposes.index')}}"><i class="bi bi-gear-wide-connected me-2"></i>Donation Purposes</a></li>
            </ul>
        </div>

        <a class="nav-link" href="{{ route('admin.appeals.index') }}"><i class="bi bi-megaphone-fill me-2"></i> Appeals</a>
        <a class="nav-link" href="{{route('admin.projects.index')}}"><i class="bi bi-stack me-2"></i> Projects</a>
        
        <a class="nav-link" href="{{route('admin.careers.index')}}"><i class="bi bi-briefcase-fill me-2"></i> Careers</a>
        <a class="nav-link" href="{{ route('admin.events.index') }}"><i class="bi bi-calendar-event-fill me-2"></i> Events</a>
        
        <a class="nav-link" href="{{ route('admin.volunteers') }}"><i class="bi bi-person-badge-fill me-2"></i> Volunteers</a>
        <a class="nav-link" href="{{ route('admin.newsletters.index') }}"><i class="bi bi-envelope-open-fill me-2"></i> Newsletter</a>
        <a class="nav-link" href="{{ route('admin.contact.index') }}"><i class="bi bi-chat-dots-fill me-2"></i> Messages</a>

        <div class="nav-item dropdown">
            <a class="nav-link dropdown-toggle" data-bs-toggle="dropdown">
                <i class="bi bi-journal-richtext me-2"></i> Blogs
            </a>
            <ul class="dropdown-menu">
                <li><a class="dropdown-item" href="{{ route('admin.posts.index') }}"><i class="bi bi-pencil-square me-2"></i> Posts</a></li>
                <li><a class="dropdown-item" href="{{ route('admin.categories.index') }}"><i class="bi bi-tags-fill me-2"></i> Categories</a></li>
            </ul>
        </div>

        <hr class="my-2" style="opacity: 0.2;">

        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="nav-link text-danger border-0 bg-transparent w-100 text-start">
                <i class="bi bi-box-arrow-right me-2"></i> Log Out
            </button>
        </form>
        
    </nav>
</aside>
<!-- MAIN -->
<main class="main">
    <div class="topbar d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <button id="menuBtn" class="btn btn-outline-primary btn-sm d-lg-none">
                <i class="bi bi-list"></i>
            </button>
            <h5 class="mb-0">@yield('page-title','Dashboard')</h5>
        </div>
        <a href="{{ url('/') }}" class="btn btn-primary btn-sm">
            <i class="bi bi-globe"></i>
        </a>
    </div>

        @if(session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

    @yield('content')

    <footer class="mt-4 text-center text-muted small">
        © {{ date('Y') }} M&A Foundation
    </footer>
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>

<script>
    const sidebar=document.getElementById('sidebar');
    const overlay=document.getElementById('overlay');
    const menuBtn=document.getElementById('menuBtn');

    menuBtn?.addEventListener('click',()=>{
        sidebar.classList.toggle('show');
        overlay.classList.toggle('show');
    });
    overlay.addEventListener('click',()=>{
        sidebar.classList.remove('show');
        overlay.classList.remove('show');
    });
</script>

@stack('js')
</body>
</html>
