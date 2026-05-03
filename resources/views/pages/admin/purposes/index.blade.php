@extends('layouts.admin')
@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-secondary text-white">
                    <h6 class="mb-0">Add New Purpose</h6>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.purposes.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="purpose_name" class="form-label fw-bold">Purpose Name</label>
                            <input type="text" name="purpose_name" id="purpose_name" 
                                   class="form-control @error('purpose_name') is-invalid @enderror" 
                                   placeholder="e.g. Zakat Fund or যাকাত ফান্ড" required>
                            @error('purpose_name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        <button type="submit" class="btn btn-success w-100 btn-sm">Save Purpose</button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0 text-dark">Donation Purposes List</h5>
                </div>
                <div class="card-body">
                    {{-- @if(session('success'))
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            {{ session('success') }}
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    @endif --}}

                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Name</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($purposes as $purpose)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td class="fw-bold">{{ $purpose->purpose_name }}</td>
                                <td>
                                    @if($purpose->is_active)
                                        <span class="badge bg-success">Active</span>
                                    @else
                                        <span class="badge bg-danger">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <form action="{{ route('admin.purposes.destroy', $purpose->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                            <i class="bi bi-trash"></i> Delete
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.purposes.status', $purpose->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm {{ $purpose->is_active ? 'btn-outline-warning' : 'btn-outline-success' }}">
                            {{ $purpose->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center text-muted">No purpose added yet.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection