<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Charge;
use App\Models\DonationPurpose;
use Srmklive\PayPal\Services\PayPal as PayPalClient;
use App\Models\Donation;
use App\Models\BankPayment;
use App\Models\UsMfsPaymentConfirmation;
use Illuminate\Support\Facades\Storage;
class DonationPaymentController extends Controller
{

public function donation(){
 $purposes = DonationPurpose::latest()->get();
 return view('pages.donation',compact('purposes'));
}
     public function pay(Request $request)
    {
               
        $validated = $request->validate([
        'amount' => 'required|numeric|min:1',
        'currency' => 'required|in:USD,EUR,BDT',
        'fname' => 'required|string|max:255',
        'lname' => 'required|string|max:255',
        'address' => 'required',
        'method' => 'required',
        'purpose' => 'required',
    ]);

    $donation = Donation::create([
        'type'           => $request->has('recurringSelect') && $request->recurringSelect ? 'recurring' : 'one-time',
        'frequency'      => $request->recurringSelect,
        'currency'       => $request->currency,
        'purpose_id'     => $request->purpose,
        'amount'         => $request->amount,
        'is_anonymous'   => $request->has('anonymous'), 
        'instructions'   => $request->instructions,    
        'first_name'     => $request->fname,
        'last_name'      => $request->lname,
        'email'          => $request->email,          
        'address'        => $request->address,
        'city'           => $request->city,
        'state'          => $request->state,
        'zip'            => $request->zip,
        'country'        => $request->country,
        'phone'          => $request->phone,          
        'payment_method' => $request->method,
        'status'         => 'pending',
    ]);

   
        return match ($request->method) {
            'stripe' => $this->stripe( $donation->id),
            'paypal' => $this->paypal( $donation->id),
            'bank' => $this->bank( $donation->id),
            'zelle' => $this->us_mfs( $donation->id),
            'venmo' => $this->us_mfs( $donation->id),
            'bkash' => $this->us_mfs( $donation->id),
            default => redirect()->route('donation')->with('error', ' payment method not connected.'),

        };
    }

    /* ================= US MFS PAYMENT ================= */

    protected function us_mfs($id){
    return view('pages.payment.us-mfs',['data'=>Donation::find($id)]);
    }

    public function submitUsMfsPayment(Request $request)
    {
        // ১. ভ্যালিডেশন
        $request->validate([
            'donation_id'    => 'required|exists:donations,id',
            'method'         => 'required|string',
            'transaction_id' => 'required|string|unique:us_mfs_payment_confirmations,transaction_id',
            'sender_info'    => 'required|string',
            'payment_proof'  => 'nullable|image|mimes:jpeg,png,jpg,pdf|max:2048', // Max 2MB
            'note'           => 'nullable|string',
        ]);

        try {
            $proofPath = null;

            // ২. ফাইল আপলোড হ্যান্ডেল করা (যদি থাকে)
            if ($request->hasFile('payment_proof')) {
                // public/storage/payment_proofs ফোল্ডারে সেভ হবে
                $proofPath = $request->file('payment_proof')->store('payment_proofs', 'public');
            }

            // ৩. ডাটাবেসে তথ্য সেভ করা
            UsMfsPaymentConfirmation::create([
                'donation_id'    => $request->donation_id,
                'method'         => $request->method,
                'transaction_id' => $request->transaction_id,
                'sender_info'    => $request->sender_info,
                'payment_proof'  => $proofPath,
                'note'           => $request->note,
                'status'         => 'pending', // ডিফল্ট স্ট্যাটাস
            ]);

            return redirect()->route('donation') // আপনার সাকসেস রুটের নাম
                ->with('success', 'Payment details submitted! We will verify it shortly.');

        } catch (\Exception $e) {
            return back()->with('error', 'Something went wrong. Please try again.');
        }
    }
    /* ================= BANK PAYMENT ================= */

    protected function bank($id){
    return view('pages.payment.bank_details',['data'=>Donation::find($id)]);
    }

    public function submitBankDetails(Request $request)
{
    $request->validate([
        'donation_id'    => 'required|exists:donations,id',
        'sender_bank'    => 'required|string|max:100',
        'sender_account' => 'required|string|max:50',
        'transaction_id' => 'required|string|unique:bank_payments,transaction_id',
        'receipt'        => 'required|image|mimes:jpeg,png,jpg,pdf|max:2048',
    ]);

    $receiptPath = null;
    if ($request->hasFile('receipt')) {
        $receiptPath = $request->file('receipt')->store('payment_receipts', 'public');
    }

    BankPayment::create([
        'donation_id'    => $request->donation_id,
        'sender_bank'    => $request->sender_bank,
        'sender_account' => $request->sender_account,
        'transaction_id' => $request->transaction_id,
        'amount'         => $request->amount,
        'receipt_path'   => $receiptPath,
        'status'         => 'pending',
    ]);
    return redirect()->route('donation')->with('success', 'Payment details submitted successfully! We will verify it soon.');
    
}

    /* ================= STRIPE ================= */

    protected function stripe($id){

    return view('pages.payment.stripe',['data'=>Donation::find($id)]);

    }

    public function stripe_process(Request $request){

        Stripe::setApiKey(config('services.stripe.secret'));
       $data =  Donation::find($request->d_id);
        try {
           
            $charge = Charge::create([
                "amount" => $data->amount * 100, 
                "currency" => strtolower($data->currency),
                "source" => $request->stripeToken, 
                "description" => "Moinuddin & Anjuman Foundation Donation" 
            ]);

          
            if ($charge->status == 'succeeded') {
                $data->status = 'success';
                $data->save();

              
              return redirect()->route('donation')->with('success', 'Payment successful!');
            }

        } catch (\Exception $e) {
            return "payment Failed ". $e->getMessage();
            return back()->with('error', 'Payment failed: ' . $e->getMessage());
        }
     
    }

    /* ================= PAYPAL ================= */

    protected function paypal($id)
    {
        $data = Donation::find($id);
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('services.paypal'));
        $provider->getAccessToken();

        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "purchase_units" => [[
                "amount" => [
                    "currency_code" => $data->currency,
                    "value" => $data->amount
                ]
            ]],
            "application_context" => [
                "return_url" => route('paypal.success',[
                'd_id'      => $data->id,
                ]),
                "cancel_url" => route('paypal.cancel')
            ]
        ]);

        return redirect(
            collect($response['links'])->where('rel', 'approve')->first()['href']
        );
    }

    /* ================= PAYPAL CALLBACK ================= */

    public function paypalSuccess(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('services.paypal'));
        $provider->getAccessToken();

        $response = $provider->capturePaymentOrder($request->token);

        if ($response['status'] === 'COMPLETED') {
             $data =  Donation::find($request->d_id);
             $data->status = 'success';
             $data->save();

            return redirect()->route('donation')->with('success', 'Donation successful');
        }

        return redirect()->route('donation')->with('error', 'Payment failed');
    }

    public function paypalCancel()
    {
        return redirect()->route('donation')->with('error', 'Payment cancelled');
    }

    /* ================= SAVE DONATION ================= */

    protected function saveDonation($amountData, $method)
    {
        Donation::create([
            'amount' => $amountData['value'],
            'currency' => $amountData['currency_code'],
            'payment_method' => $method,
            'status' => 'paid'
        ]);
    }
}
