<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Career;
use App\Models\JobApplication;
class CareersController extends Controller
{
     public function index()
    {
        $careers = Career::withCount('applications')->latest()->get();
        return view('pages.admin.careers.index', compact('careers'));
    }

    public function create()
    {
        return view('pages.admin.careers.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'location' => 'required',
            'experience' => 'required',
            'description' => 'required',
        ]);

        Career::create($request->all());

        return redirect()->route('admin.careers.index')
            ->with('success', 'Career added successfully');
    }

    public function edit(Career $career)
    {
        return view('pages.admin.careers.edit', compact('career'));
    }

    public function update(Request $request, Career $Career)
    {
        $Career->update($request->all());
        return redirect()->back()->with('success', 'Updated');
    }

    public function destroy(Career $Career)
    {
        $Career->delete();
        return redirect()->back()->with('success', 'Deleted');
    }

    public function applied($job_id){
        // return $job_id;
       $applications= JobApplication::where('job_id',$job_id)->get();
       return view('pages.admin.careers.apply',compact('applications'));
    }
}
