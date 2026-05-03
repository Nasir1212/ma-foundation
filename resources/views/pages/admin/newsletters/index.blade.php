@extends('layouts.admin')
@section('title', 'Send Newsletter - M&A Foundation')

@section('content')
<div class="container-fluid">

  <div class="d-flex justify-content-between mb-3">
    <h4>Newsletter Subscribers</h4>
    <a href="{{ route('admin.newsletters.create') }}" class="btn btn-success">
      Send Newsletter
    </a>
  </div>

  <div class="card">
    <div class="card-body table-responsive">
      <table class="table table-bordered">
        <thead>
          <tr>
            <th>#</th>
            <th>Email</th>
            <th>Date</th>
            <th width="80">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($subscribers as $key => $item)
          <tr>
            <td>{{ $key + 1 }}</td>
            <td>{{ $item->email }}</td>
            <td>{{ $item->created_at->format('d M Y') }}</td>
            <td>
              <form method="POST"
                    action="{{ route('admin.newsletters.destroy', $item->id) }}"
                    onsubmit="return confirm('Delete?')">
                @csrf
                @method('DELETE')
                <button class="btn btn-danger btn-sm">X</button>
              </form>
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>

      {{ $subscribers->links() }}
    </div>
  </div>

</div>
@endsection
