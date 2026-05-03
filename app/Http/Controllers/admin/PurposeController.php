<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\DonationPurpose;
use Illuminate\Http\Request;

class PurposeController extends Controller
{

    public function index()
    {
        $purposes = DonationPurpose::latest()->get();
        return view('pages.admin.purposes.index', compact('purposes'));
    }

    // পারপাস সেভ করার ফাংশন
    public function store(Request $request)
    {
        $request->validate([
            'purpose_name' => 'required|unique:donation_purposes'
        ]);

        DonationPurpose::create([
            'purpose_name' => $request->purpose_name
        ]);

        return back()->with('success', 'donation purpose name');
    }

    public function destroy($id)
    {
        DonationPurpose::findOrFail($id)->delete();
        return back()->with('success', 'Purpose deleted successfully!');
    }

    public function toggleStatus($id)
{
    $purpose = DonationPurpose::findOrFail($id);
    
    // স্ট্যাটাস উল্টে দেওয়া (১ থাকলে ০, ০ থাকলে ১)
    $purpose->is_active = !$purpose->is_active;
    $purpose->save();

    return back()->with('success', 'Status updated successfully!');
}
}