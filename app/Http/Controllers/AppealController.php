<?php
namespace App\Http\Controllers;
use App\Models\Appeal;
use Illuminate\Http\Request;

class AppealController extends Controller
{

     // List all appeals
    public function index()
    {
        $appeals = Appeal::latest()->paginate(20);
        return view('pages.admin.appeals.index', compact('appeals'));
    }

    // Show single appeal
    public function show(Appeal $appeal)
    {
        return view('pages.admin.appeals.show', compact('appeal'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'       => 'required|string',
            'guardian_name'   => 'nullable|string',
            'mobile'          => 'required|string',
            'nid'             => 'nullable|string',
            'family_members'  => 'required|integer',

            'district'        => 'required|string',
            'upazila'         => 'required|string',
            'union'           => 'required|string',
            'village'         => 'required|string',

            'disaster_type'   => 'required|string',
            'disaster_date'   => 'required|date',

            'assistance'      => 'nullable|array',
            'description'     => 'required|string',

            'images.*'        => 'nullable|image|max:2048',
            'declaration'     => 'required',
        ]);

        // Upload images
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $image) {
                $paths[] = $image->store('appeals', 'public');
            }
            $data['images'] = $paths;
        }

        Appeal::create($data);

        return back()->with('success', 'Your appeal has been submitted successfully.');
    }
}
