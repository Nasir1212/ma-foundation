@extends('layouts.app')
@section('title', 'Bank Info  - M&A Foundation')
@section('content')
<div class="container mt-5 mb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow border-0">
                <div class="card-header bg-success text-white py-3 text-center">
                    <h5 class="mb-0"><i class="bi bi-check-circle me-2"></i>Submit Payment Confirmation</h5>
                </div>
                
                <div class="card-body p-4">
                    <div class="alert alert-info border-0 shadow-sm">
                        <strong>Instructions:</strong> Please complete the transfer to our bank account first, then fill out this form with the payment details for verification.
                    </div>

                    <form action="{{route('bankpayment.submit.details')}}" method="POST" enctype="multipart/form-data" >
                        @csrf
                        <input type="hidden" name="donation_id" value="{{ $data->id }}">
                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <label for="sender_bank" class="form-label fw-bold">From Which Bank?</label>
                                <input type="text" name="sender_bank" id="sender_bank" class="form-control" placeholder="e.g. Brac Bank" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="sender_account" class="form-label fw-bold">Your Account </label>
                                <input type="text" name="sender_account" id="sender_account" class="form-control" placeholder="Last 4 digits or full number" required>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="transaction_id" class="form-label fw-bold">Transaction ID / Reference</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light"><i class="bi bi-hash"></i></span>
                                    <input type="text" name="transaction_id" id="transaction_id" class="form-control" placeholder="TRX12345678" required>
                                </div>
                                <small class="text-muted">Enter the unique transaction ID provided by your bank.</small>
                            </div>

                            <div class="col-md-12 mb-3">
                                <label for="amount" class="form-label fw-bold">Total Amount Sent</label>
                                <div class="input-group">
                                    <span class="input-group-text">৳</span>
                                    <input type="number" readonly name="amount" class="form-control" value="{{ $data->amount }}" readonly>
                                </div>
                            </div>

                            <div class="col-md-12 mb-4">
                                <label for="receipt" class="form-label fw-bold">Upload Proof of Payment (Optional)</label>
                                <input class="form-control" type="file" id="receipt" name="receipt" accept="image/*,.pdf">
                                <div class="form-text">Max size 2MB (Image or PDF).</div>
                            </div>
                        </div>

                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-success btn-sm btn-block">
                                <i class="bi bi-send-fill me-2"></i>Confirm My Payment
                            </button>
                            <a href="{{ url('/') }}" class="btn btn-link text-secondary">Cancel & Go Back</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('js')

<script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('Account Number Copied to Clipboard!');
        }).catch(err => {
            console.error('Failed to copy: ', err);
        });
    }
</script>

@endpush