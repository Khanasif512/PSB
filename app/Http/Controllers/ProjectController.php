<?php

namespace App\Http\Controllers;

use App\Models\Backend\Project;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\File;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $projects=Project::orderBy('id','desc')->get();
        return view('backend.project.index',compact('projects'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
         $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);

        $project = new Project();
        $project->title = $request->title;
        $project->description = $request->description;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $location = public_path('Backend/projectimage/' . $imageName);
            Image::read($image)->save($location);

            $project->image = $imageName;
        }

        $project->save();

        return redirect()->back()->with('success', 'Projects Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $editProject= $project;
        $projects = Project::orderBy('id','desc')->get();

        return view('backend.project.index', compact('projects', 'editProject'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
         $request->validate([
            'title' => 'required',
            'description' => 'required',
            'image' => 'nullable|image',
        ]);


        $project->title = $request->title;
        $project->description = $request->description;

        if ($request->hasFile('image')) {
            if ($project->image && file_exists(public_path('Backend/projectimage/' . $project->image))) {
                unlink(public_path('Backend/projectimage/' . $project->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $location = public_path('Backend/projectimage/' . $imageName);

            \Intervention\Image\Laravel\Facades\Image::read($image)->save($location);

            $project->image = $imageName;
        }

        $project->save();

        return redirect()->back()->with('success', 'Projects updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
           if ($project->image && file_exists(public_path('Backend/projectimage/' . $project->image))) {
            unlink(public_path('Backend/projectimage/' . $project->image));
        }

        $project->delete();
        return redirect()->route('project.index')->with('success', 'Projects deleted successfully.');
    }
}
