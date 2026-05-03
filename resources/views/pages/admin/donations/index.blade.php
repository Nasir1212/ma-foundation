@extends('layouts.admin')

@section('content')


<table class="table table-hover">
    <thead>
        <tr>
            <th>Date</th>
            <th>Donor Name</th>
            <th>Amount</th>
            <th>Purpose</th>
            <th>Method</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($donations as $donation)
        <tr>
            <td>{{ $donation->created_at->format('d M, Y') }}</td>
            <td>
                {{ $donation->is_anonymous ? 'Anonymous' : $donation->first_name . ' ' . $donation->last_name }}
                <br><small class="text-muted">{{ $donation->email }}</small>
            </td>
            <td><strong>{{ $donation->currency }} {{ $donation->amount }}</strong></td>
            <td>{{ $donation->purpose->purpose_name ?? 'N/A' }}</td>
            <td><span class="badge bg-info">{{ strtoupper($donation->payment_method) }}</span></td>
            <td>
                <span class="badge {{ $donation->status == 'completed' ? 'bg-success' : 'bg-warning' }}">
                    {{ ucfirst($donation->status) }}
                </span>
            </td>
            <td>
                <a href="{{ route('admin.donations.show', $donation->id) }}" class="btn btn-sm btn-primary">View</a>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

{{ $donations->links() }}
@endsection
