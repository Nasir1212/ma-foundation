<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventRegistration;   
class EventPageController extends Controller
{
   public function index()
    {
        return view('pages.events', [
            'upcoming' => Event::where('type','upcoming')->get(),
            'past'     => Event::where('type','past')->latest()->take(6)->get(),
        ]);
    }

    

    public function register(Request $request)
    {
        EventRegistration::create($request->all());
        return back()->with('success','Registration successful');
    }
}
