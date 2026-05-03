@extends('layouts.app')

@section('title', 'Confirm Payment - M&A Foundation')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-lg border-0 rounded-4">
                <div class="card-header bg-success text-white text-center py-4">
                    <h3 class="fw-bold mb-0">Payment Confirmation</h3>
                    <p class="mb-0 text-white-50">Please provide the details of your transfer</p>
                </div>

                <div class="card-body p-4 p-lg-5">
                    <div class="alert alert-warning border-0 shadow-sm mb-4">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>
                        Ensure you have already sent the money via <strong>{{ strtoupper($data->payment_method) }}</strong> before submitting this form.
                    </div>

                    <form action="
                    {{ route('usmfs.payment.submit') }}
                     " method="POST" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="donation_id" value="{{ $data->id }}">
                        <input type="hidden" name="method" value="{{ $data->payment_method }}">

                        <div class="d-flex justify-content-between align-items-center bg-light p-3 rounded-3 mb-4">
                            <div>
                                <span class="text-muted d-block small">Amount to Verify</span>
                                <h4 class="fw-bold mb-0 text-success">
                                    {{ $data->currency == 'BDT' ? '৳' : '$' }}{{ number_format($data->amount, 2) }}
                                </h4>
                            </div>
                            <div class="text-end">
                                <span class="text-muted d-block small">Payment Method</span>
                                <span class="badge bg-primary fs-6">{{ strtoupper($data->payment_method) }}</span>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label fw-bold">Transaction ID / Reference Number <span class="text-danger">*</span></label>
                                <input type="text" name="transaction_id" class="form-control form-control-lg @error('transaction_id') is-invalid @enderror" 
                                       placeholder="Enter the ID from your receipt" required>
                                @error('transaction_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Your Account Info (Email/Username/Phone) <span class="text-danger">*</span></label>
                                <input type="text" name="sender_info" class="form-control form-control-lg @error('sender_info') is-invalid @enderror" 
                                       placeholder="e.g. @Moinuddin-Sarker or your email" required>
                                <div class="form-text">This helps us match the payment on our statement.</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Upload Screenshot/Receipt (Optional)</label>
                                <div class="input-group">
                                    <input type="file" name="payment_proof" class="form-control" id="inputGroupFile02" accept="image/*,.pdf">
                                    <label class="input-group-text" for="inputGroupFile02">Upload</label>
                                </div>
                                <div class="form-text">Image or PDF (Max 2MB).</div>
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Extra Note (Optional)</label>
                                <textarea name="note" class="form-control" rows="2" placeholder="Any specific instruction..."></textarea>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mt-5">
                            <button type="submit" class="btn btn-success btn-lg fw-bold py-3 shadow">
                                <i class="bi bi-shield-check me-2"></i>SUBMIT FOR VERIFICATION
                            </button>
                            <a href="{{ url()->previous() }}" class="btn btn-link text-secondary">Go Back & Change Method</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection