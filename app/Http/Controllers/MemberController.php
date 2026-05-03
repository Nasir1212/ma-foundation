<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Member;

class MemberController extends Controller
{
     public function store(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string|max:150',
            'email'      => 'required|email',
            'phone'      => 'required|string|max:20',
            'profession' => 'nullable|string|max:100',
            'address'    => 'required|string',
            'reason'     => 'nullable|string',
        ]);

        Member::create($validated);

        return back()->with('success', 'Your membership application has been submitted successfully.');
    }
}
