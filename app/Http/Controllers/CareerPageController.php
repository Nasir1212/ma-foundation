<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\JobApplication;
class CareerPageController extends Controller
{
    public function career(){
        
        $careers = Career::where('is_active', true)->get();
          return view('pages.career',compact('careers'));
    }

    public function apply(Request $request)
{
    $request->validate([
        'job_id' => 'required|exists:careers,id',
        'first_name' => 'required',
        'last_name' => 'required',
        'email' => 'required|email',
        'phone' => 'required',
        'resume' => 'required|mimes:pdf,doc,docx|max:2048',
    ]);

    $path = $request->file('resume')->store('resumes', 'public');

    JobApplication::create([
        'job_id' => $request->job_id,
        'first_name' => $request->first_name,
        'last_name' => $request->last_name,
        'email' => $request->email,
        'phone' => $request->phone,
        'resume' => $path,
        'cover_letter' => $request->cover_letter,
    ]);

    return back()->with('success', 'Application submitted successfully!');
}
}
