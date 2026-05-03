@extends('layouts.app')
@section('title', 'Blog & News - M&A Foundation')
@section('content')

<section class="text-white text-center fade-in"
 style="background:linear-gradient(rgb(16 16 16 / 29%), rgb(15 157 88 / 43%)), url(https://images.unsplash.com/photo-1526256262350-7da7584cf5eb) center / cover fixed no-repeat; padding:120px 0;">
  <div class="container">
    <h1 class="fw-bold _text_light">Blog & News</h1>
    <p class="lead col-lg-8 mx-auto _text_light text-center">
      Latest updates, impact reports, community stories, and awareness articles from M&A Foundation.
    </p>
  </div>
</section>

<section class="py-5">
  <div class="container fade-in">
    <div class="row">

      <div class="col-lg-8">

        <form action="{{ route('blog') }}" method="GET" class="mb-4">
          <input type="text" name="search" value="{{ request('search') }}"
            class="form-control form-control-lg"
            placeholder="Search articles, reports, news...">
        </form>

        <div class="row g-4">
          @forelse($posts as $post)
          <div class="col-md-6">
            <div class="card border-0 shadow h-100">
              <img src="{{ $post->image ? asset($post->image) : 'https://via.placeholder.com/600x400' }}"
                   class="card-img-top" style="height:220px;object-fit:cover;"
                   alt="{{ $post->title }}" loading="lazy">

              <div class="card-body">
                <span class="badge bg-success mb-2">
                    {{ $post->cat->name ?? 'Uncategorized' }}
                </span>
                
                <h5 class="fw-bold">{{ $post->title }}</h5>
                
                <p class="small text-muted">
                    Published on {{ $post->published_at ? $post->published_at->format('M d, Y') : $post->created_at->format('M d, Y') }}
                </p>

                <p class="text-muted">
                  {{ $post->excerpt ?? Str::limit(strip_tags($post->content), 120) }}
                </p>

                <a href="{{ route('blog.show', $post->slug) }}" class="text-success fw-semibold">
                  Read More →
                </a>
              </div>
            </div>
          </div>
          @empty
          <div class="col-12 text-center py-5">
              <p class="text-muted">No posts found.</p>
          </div>
          @endforelse
        </div>

        <div class="mt-5 d-flex justify-content-center">
          {{ $posts->links() }}
        </div>

      </div>

      <div class="col-lg-4">

        <div class="bg-light p-4 rounded shadow-sm mb-4">
          <h5 class="fw-bold mb-3">Categories</h5>
          <ul class="list-unstyled">
            @foreach($categories as $category)
                <li class="mb-2">
                    <a href="{{ route('blog', ['category' => $category->id]) }}" class="text-decoration-none text-dark">
                        {{ $category->name }}
                    </a>
                </li>
            @endforeach
          </ul>
        </div>

        <div class="bg-white p-4 rounded shadow-sm border">
          <h5 class="fw-bold mb-3">Latest Post</h5>
          @if($posts->first())
              <p class="fw-semibold mb-1">{{ $posts->first()->title }}</p>
              <small class="text-muted">
                {{ Str::limit(strip_tags($posts->first()->content), 80) }}
              </small>
              <br>
              <a href="{{ route('blog.show', $posts->first()->slug) }}" class="small text-success">Read this update →</a>
          @endif
        </div>

      </div>

    </div>
  </div>
</section>

@endsection