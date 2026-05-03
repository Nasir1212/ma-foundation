<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Donation;

class AdminDonation extends Controller
{
   public function index()
{
    $donations = Donation::with('purpose')->latest()->paginate(20);
    return view('pages.admin.donations.index', compact('donations'));
}

public function show($id)
{
    $donation = Donation::with(['purpose', 'bankPayment', 'mfsPayment'])->findOrFail($id);
    return view('pages.admin.donations.show', compact('donation'));
}

public function updateStatus(Request $request, $id)
{
    $donation = Donation::findOrFail($id);
    $donation->update([
        'status' => $request->status
    ]);

    // আপনি চাইলে এখানে পেমেন্ট টেবিলের স্ট্যাটাসও আপডেট করতে পারেন
    if($donation->bankPayment) {
        $donation->bankPayment->update(['status' => $request->status]);
    }

    return back()->with('success', 'Donation status has been updated to ' . $request->status);
}
}
