@extends('layouts.admin')
@section('title', 'Create New Post')

@section('content')
<div class="container py-5">
    <div class="card shadow border-0">
        <div class="card-header bg-success text-white">
            <h6 class="mb-0">New Blog Post</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Title</label>
                        <input type="text" name="title" id="title" class="form-control" placeholder="Post Title" required>
                    </div>

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Slug</label>
                        <input type="text" name="slug" id="slug" class="form-control" placeholder="post-url-slug" readonly>
                        <small class="text-muted">Auto-generated from title</small>
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Category</label>
                        <select name="category" class="form-select" required>
                        @foreach($categories as $category)
                        <option value="{{ $category->id }}"    >
                        {{ $category->name }}
                        </option>
                        @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Published Date</label>
                        <input type="date" name="published_at" class="form-control" value="{{ date('Y-m-d') }}">
                    </div>

                    {{-- <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Status</label>
                        <select name="status" class="form-select">
                            <option value="1">Published</option>
                            <option value="0">Draft</option>
                        </select>
                    </div> --}}

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-bold">Featured Image</label>
                        <input type="file" name="image" class="form-control" accept="image/*">
                    </div>
{{-- 
                    <div class="col-12 mb-3">
                        <label class="form-label fw-bold">Excerpt (Short Summary)</label>
                        <textarea name="excerpt" class="form-control" rows="2" placeholder="Brief summary for the listing page..."></textarea>
                    </div> --}}

                    <div class="col-12 mb-4">
                        <label class="form-label fw-bold">Full Content</label>
                        <textarea name="content" id="editor" class="form-control" cols="50" rows="20"></textarea>
                    </div>
                </div>

                <div class="gap-2 d-flex">
                    <button type="submit" class="btn btn-success px-5">Save Post</button>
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

    // Auto-generate Slug from Title
    // const titleInput = document.querySelector('#title');
    // const slugInput = document.querySelector('#slug');

    // titleInput.addEventListener('keyup', () => {
    //     const title = titleInput.value;
    //     const slug = title.toLowerCase().replace(/[^\w ]+/g, '').replace(/ +/g, '-');
    //     slugInput.value = slug;
    // });
</script>
@endsection