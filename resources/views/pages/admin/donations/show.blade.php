@extends('layouts.admin')

@section('content')
<div class="container-fluid mt-4">
    <div class="row">
        <div class="col-md-7">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Donor Information</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr><th width="30%">Name:</th><td>{{ $donation->first_name }} {{ $donation->last_name }}</td></tr>
                        <tr><th>Email:</th><td>{{ $donation->email }}</td></tr>
                        <tr><th>Phone:</th><td>{{ $donation->phone }}</td></tr>
                        <tr><th>Address:</th><td>{{ $donation->address }}, {{ $donation->city }}, {{ $donation->country }}</td></tr>
                        <tr><th>Anonymous:</th><td>{{ $donation->is_anonymous ? 'Yes' : 'No' }}</td></tr>
                        <tr><th>Instructions:</th><td>{{ $donation->instructions ?? 'No extra info' }}</td></tr>
                    </table>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0">Donation Summary</h5>
                </div>
                <div class="card-body">
                    <table class="table table-sm">
                        <tr><th width="30%">Amount:</th><td><strong>{{ $donation->currency }} {{ $donation->amount }}</strong></td></tr>
                        <tr><th>Purpose:</th><td>{{ $donation->purpose->purpose_name ?? 'N/A' }}</td></tr>
                        <tr><th>Type:</th><td>{{ ucfirst($donation->type) }} ({{ $donation->frequency ?? 'One-time' }})</td></tr>
                        <tr><th>Payment Method:</th><td><span class="badge bg-secondary">{{ strtoupper($donation->payment_method) }}</span></td></tr>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card shadow-sm border-warning mb-4">
                <div class="card-header bg-warning text-dark font-weight-bold">
                    <h5 class="mb-0">Payment Verification</h5>
                </div>
                <div class="card-body">
                    {{-- ১. অনলাইন পেমেন্ট (PayPal/Stripe) --}}
                    @if(in_array($donation->payment_method, ['paypal', 'stripe']))
                        <div class="alert alert-success border-0 shadow-sm">
                            <strong>API Payment:</strong> Verified by system.
                        </div>

                    {{-- ২. ব্যাংক পেমেন্ট ডিটেইলস --}}
                    @elseif($donation->bankPayment)
                        <h6 class="fw-bold">Bank Transfer Evidence:</h6>
                        <ul class="list-group mb-3">
                            <li class="list-group-item">Bank: <b>{{ $donation->bankPayment->sender_bank }}</b></li>
                            <li class="list-group-item">Account: <b>{{ $donation->bankPayment->sender_account }}</b></li>
                            <li class="list-group-item">Trx ID: <b class="text-danger">{{ $donation->bankPayment->transaction_id }}</b></li>
                        </ul>
                        @if($donation->bankPayment->receipt_path)
                            <a href="{{ asset('storage/' . $donation->bankPayment->receipt_path) }}" target="_blank" class="btn btn-dark btn-sm w-100 mb-3">
                                <i class="bi bi-file-earmark-image"></i> View Receipt Image/PDF
                            </a>
                        @endif

                    {{-- ৩. MFS/Manual পেমেন্ট ডিটেইলস --}}
                    @elseif($donation->mfsPayment)
                        <h6 class="fw-bold">MFS Confirmation:</h6>
                        <ul class="list-group mb-3">
                            <li class="list-group-item">Method: <b class="text-primary">{{ strtoupper($donation->mfsPayment->method) }}</b></li>
                            <li class="list-group-item">Sender Info: <b>{{ $donation->mfsPayment->sender_info }}</b></li>
                            <li class="list-group-item">Trx ID: <b class="text-danger">{{ $donation->mfsPayment->transaction_id }}</b></li>
                        </ul>
                        @if($donation->mfsPayment->payment_proof)
                            <a href="{{ asset('storage/' . $donation->mfsPayment->payment_proof) }}" target="_blank" class="btn btn-dark btn-sm w-100 mb-3">
                                <i class="bi bi-file-earmark-check"></i> View Payment Proof
                            </a>
                        @endif
                    @else
                        <div class="alert alert-light text-center">Manual proof not submitted.</div>
                    @endif

                    <hr>
                    
                    <form action="
                    {{ route('admin.donation.status', $donation->id) }}
                     " method="POST">
                        @csrf
                        <label class="form-label fw-bold">Update Donation Status:</label>
                        <select name="status" class="form-select mb-3">
                            <option value="pending" {{ $donation->status == 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="completed" {{ $donation->status == 'completed' ? 'selected' : '' }}>Completed (Success)</option>
                            <option value="failed" {{ $donation->status == 'failed' ? 'selected' : '' }}>Failed / Rejected</option>
                        </select>
                        <button type="submit" class="btn btn-success w-100">Save Changes</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection