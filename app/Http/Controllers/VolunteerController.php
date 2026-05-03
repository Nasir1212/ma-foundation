<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Volunteer;
class VolunteerController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'first_name' => 'required|string|max:100',
            'last_name'  => 'required|string|max:100',
            'phone'      => 'required|string|max:20',
            'email'      => 'required|email',
            'birth_month'=> 'required|numeric',
            'birth_day'  => 'required|numeric',
            'birth_year' => 'required|numeric',

            'address_1'  => 'required|string',
            'address_2'  => 'nullable|string',
            'city'       => 'required|string',
            'state'      => 'required|string',
            'zip'        => 'required|string',

            'emergency_first_name' => 'required|string',
            'emergency_last_name'  => 'required|string',
            'emergency_phone'      => 'required|string',
            'relationship'         => 'required|string',

            'roles'      => 'nullable|array',
            'notes'      => 'nullable|string',
        ]);

        // roles array → JSON
        $validated['roles'] = json_encode($request->roles);

        // Save to DB (Example)
        Volunteer::create($validated);

        return redirect()->back()->with('success', 'Volunteer Application submitted successfully!');
    }

      public function index()
    {
        $volunteers = Volunteer::latest()->paginate(10);
        return view('pages.admin.volunteers.index', compact('volunteers'));
    }

    // Single view
    public function show($id)
    {
        $volunteer = Volunteer::findOrFail($id);
        return view('pages.admin.volunteers.show', compact('volunteer'));
    }

    // Status update
    public function status(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,approved,rejected'
        ]);

        $volunteer = Volunteer::findOrFail($id);
        $volunteer->status = $request->status;
        $volunteer->save();

        return back()->with('success', 'Volunteer status updated');
    }
}
