@extends('layouts.admin')
@section('title', 'Edit Post: ' . $post->title)

@section('content')
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-primary text-white">
            <h6 class="mb-0">Edit Blog Post</h6>
        </div>
        <div class="card-body">
            {{-- Note the route change and the @method('PUT') --}}
            <form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" 
                               value="{{ old('title', $post->title) }}" required>
                    </div>

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" 
                               value="{{ old('slug', $post->slug) }}" required>
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" required>
                          @foreach($categories as $category)
                            <option value="{{ $category->id }}" 
                            {{ (old('category_id', $post->category_id) == $category->id) ? 'selected' : '' }}>
                            {{ $category->name }}
                            </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Published Date</label>
                        {{-- Format date for the HTML input (YYYY-MM-DD) --}}
                        <input type="date" name="published_at" class="form-control" 
                               value="{{ old('published_at', $post->published_at ? $post->published_at->format('Y-m-d') : '') }}">
                    </div>

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1" {{ old('status', $post->status) == 1 ? 'selected' : '' }}>Published</option>
                            <option value="0" {{ old('status', $post->status) == 0 ? 'selected' : '' }}>Draft</option>
                        </select>
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Featured Image</label>
                        @if($post->image)
                            <div class="mb-2">
                                <img src="{{ asset( $post->image) }}" alt="Current Image" class="rounded border" style="height: 120px; width: auto; object-fit: cover;">
                                <p class="small text-muted">Current image displayed above. Upload a new one to replace it.</p>
                            </div>
                        @endif
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>

                    {{-- <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Excerpt (Short Summary)</label>
                        <textarea name="excerpt" class="form-control" rows="2">{{ old('excerpt', $post->excerpt) }}</textarea>
                    </div> --}}

                    <div class="col-12 mb-4">
                        <label class="form-label fw-bold">Full Content</label>
                        <textarea name="content" id="editor" class="form-control" cols="50" rows="20">{!! old('content', $post->content) !!}</textarea>
                    </div>
                </div>

                <div class="gap-2 d-flex">
                    <button type="submit" class="btn btn-primary px-5">Update Post</button>
                    <a href="{{ route('admin.posts.index') }}" class="btn btn-light border">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.ckeditor.com/ckeditor5/36.0.1/classic/ckeditor.js"></script>
<script>
    // Initialize Editor
    ClassicEditor.create(document.querySelector('#editor')).catch(error => { console.error(error); });

    // Auto-generate Slug (Only if you want to allow slug changes on title edit)
    const titleInput = document.querySelector('#title');
    const slugInput = document.querySelector('#slug');

    // titleInput.addEventListener('keyup', () => {
    //     const title = titleInput.value;
    //     const slug = title.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
    //     slugInput.value = slug;
    // });
</script>
@endsection