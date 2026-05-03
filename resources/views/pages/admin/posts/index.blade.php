@extends('layouts.admin')

@section('content')
<div class="d-flex justify-content-between mb-3">
  <h4>Blog Posts</h4>
  <a href="{{ route('admin.posts.create') }}" class="btn btn-success">+ New</a>
</div>

<table class="table table-bordered">
  <thead>
    <tr>
      <th>Title</th>
      <th>Category</th>
      <th>Date</th>
      <th width="120">Action</th>
    </tr>
  </thead>
  <tbody>
    @foreach($posts as $post)
    <tr>
      <td>{{ $post->title }}</td>
      <td>{{ $post->cat->name }}</td>
      <td>{{ $post->published_at?->format('d M Y') }}</td>
      <td>
        <a href="{{ route('admin.posts.edit',$post) }}" class="btn btn-sm btn-primary">Edit</a>

        <form action="{{ route('admin.posts.destroy',$post) }}"
              method="POST" class="d-inline">
          @csrf @method('DELETE')
          <button class="btn btn-sm btn-danger"
                  onclick="return confirm('Delete?')">
            Del
          </button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

{{ $posts->links() }}
@endsection
