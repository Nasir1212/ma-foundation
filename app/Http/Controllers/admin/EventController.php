<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\EventRegistration;
class EventController extends Controller
{
   public function index()
    {
        $events = Event::latest()->get();
        return view('pages.admin.events.index', compact('events'));
    }

    public function create()
    {
        return view('pages.admin.events.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title'=>'required',
            'badge'=>'nullable',
            'location'=>'required',
            'event_date'=>'required|date',
            'type'=>'required',
            'description'=>'required',
            'image'=>'required|image'
        ]);

        $data['image'] = $request->image->store('events','public');

        Event::create($data);
        return back()->with('success','Event added');
    }

    public function registrations()
    {
        $registrations = EventRegistration::with('event')->latest()->get();
        return view('admin.events.registrations', compact('registrations'));
    }


    public function destroy(Event $event)
    {
        $event->delete();
        return back()->with('success','Event deleted');
    }
    public function show(Event $event)
    {
        return view('pages.admin.events.show', compact('event'));
    }
    public function update(Request $request, Event $event)
    {
        $data = $request->validate([
            'title'=>'required',
            'badge'=>'nullable',
            'location'=>'required',
            'event_date'=>'required|date',
            'type'=>'required',
            'description'=>'required',
            'image'=>'nullable|image'
        ]);

        if($request->hasFile('image')){
            $data['image'] = $request->image->store('events','public');
        }

        $event->update($data);
        return back()->with('success','Event updated');


    }


       public function edit(Event $event)
    {

        return view('pages.admin.events.edit', compact('event'));
    }

}
