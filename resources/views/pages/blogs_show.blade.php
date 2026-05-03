@extends('layouts.app')
@section('title', $post->title . ' - M&A Foundation')
@section('content')

<section class="py-5 bg-light" style="margin-top:10rem ;">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10 text-center">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb justify-content-center">
                        <li class="breadcrumb-item"><a href="{{ route('blog') }}" class="text-success text-decoration-none">Blog</a></li>
                        <li class="breadcrumb-item active">{{ $post->cat->name ?? 'News' }}</li>
                    </ol>
                </nav>
                <h1 class="fw-bold display-5 mb-3">{{ $post->title }}</h1>
                <p class="text-muted">
                    <i class="bi bi-calendar-event me-1"></i> 
                    {{ $post->published_at ? $post->published_at->format('F d, Y') : $post->created_at->format('F d, Y') }}
                    <span class="mx-2">|</span>
                    <span class="badge bg-success text-uppercase">{{ $post->cat->name ?? 'General' }}</span>
                </p>
            </div>
        </div>
    </div>
</section>

<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="mb-5">
                    <img src="{{ $post->image ? asset( $post->image) : 'https://via.placeholder.com/1200x600' }}" 
                         class="img-fluid rounded shadow-sm w-100" alt="{{ $post->title }}">
                </div>

                <div class="post-body fs-5 lh-lg text-secondary">
                    {!! $post->content !!}
                </div>

                <hr class="my-5">

                <div class="d-flex justify-content-between align-items-center">
                    <a href="{{ route('blog') }}" class="btn btn-outline-success">
                        ← Back to Blog
                    </a>
                    {{-- <div class="share-buttons">
                        <span class="small text-muted me-2">Share:</span>
                        <a href="#" class="text-success me-2"><i class="bi bi-facebook"></i></a>
                        <a href="#" class="text-success me-2"><i class="bi bi-twitter"></i></a>
                    </div> --}}
                </div>
            </div>

            <div class="col-lg-4 mt-5 mt-lg-0">
                <div class="sticky-top" style="top: 100px;">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-body p-4">
                            <h5 class="fw-bold mb-3 border-bottom pb-2">Recent Updates</h5>
                            @foreach($recentPosts as $recent)
                            <div class="mb-3">
                                <a href="{{ route('blog.show', $recent->slug) }}" class="text-decoration-none text-dark fw-semibold d-block mb-1">
                                    {{ Str::limit($recent->title, 60) }}
                                </a>
                                <small class="text-muted small">{{ $recent->created_at->format('M d, Y') }}</small>
                            </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-success text-white p-4 rounded shadow-sm">
                        <h5 class="fw-bold">Make a Difference</h5>
                        <p class="small text-white">Your donation helps us continue our relief work and community support projects.</p>
                        <a href="{{route('donation')}}" class="btn btn-light btn-sm w-100 fw-bold">Donate Now</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection