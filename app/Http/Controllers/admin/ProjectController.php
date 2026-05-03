<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
class ProjectController extends Controller
{
   public function index()
{
    $projects = Project::latest()->get();
    return view('pages.admin.projects.index', compact('projects'));
}

public function create()
{
    return view('pages.admin.projects.create');
}

public function store(Request $request)
{
    $data = $request->validate([
        'title' => 'required',
        'description' => 'required',
        'type' => 'required',
        'image' => 'nullable|image'
    ]);

    if ($request->hasFile('image')) {
        $data['image'] = $request->file('image')->store('projects','public');
    }

    Project::create($data);
    return redirect()->route('admin.projects.index')->with('success','Project Added');
}

public function edit(Project $project){
 return view('pages.admin.projects.edit',compact('project'));
}

public function update(Request $request, Project $project)
{
    $data = $request->validate([
        'title'       => 'required|string|max:255',
        'description' => 'required|string',
        'type'        => 'required|in:ongoing,future',
        'image'       => 'nullable|image|max:2048',
        'donatable'   => 'nullable'
    ]);

    // checkbox handle
    $data['donatable'] = $request->has('donatable');

    // image upload
    if ($request->hasFile('image')) {

        // delete old image
        if ($project->image && file_exists(public_path($project->image))) {
            unlink(public_path($project->image));
        }

        $imageName = time().'_'.$request->image->getClientOriginalName();
        $request->image->move(public_path('uploads/projects'), $imageName);

        $data['image'] = 'uploads/projects/'.$imageName;
    }

    $project->update($data);

    return redirect()
        ->route('admin.projects.index')
        ->with('success', 'Project Updated Successfully');
}

public function programs()
{
    return view('pages.programs', [
        'ongoingProjects' => Project::where('type','ongoing')->get(),
        'futureProjects'  => Project::where('type','future')->get(),
    ]);
}

}
