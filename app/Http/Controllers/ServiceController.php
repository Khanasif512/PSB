<?php

namespace App\Http\Controllers;

use App\Models\Backend\Service;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\File;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function service()
    {
        $services =  Service::orderBy('id', 'desc')->get();
        return view('backend.services.index', compact('services'));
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
            'icon' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);

        $service = new Service();
        $service->title = $request->title;
        $service->description = $request->description;

        if ($request->hasFile('icon')) {
            $icon = $request->file('icon');
            $iconName = time() . '.' . $icon->getClientOriginalExtension();
            $location = public_path('Backend/serviceicon/' . $iconName);
            Image::read($icon)->resize(32, 32)->save($location);

            $service->icon = $iconName;
        }

        $service->save();

        return redirect()->back()->with('success', 'Services Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Service $service)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Service $service)
    {
        $editService = $service;
        $services = Service::orderBy('id', 'desc')->get();

        return view('backend.services.index', compact('services', 'editService'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Service $service)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
            'icon' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:1024',
        ]);


        $service->title = $request->title;
        $service->description = $request->description;

        if ($request->hasFile('icon')) {
            if ($service->icon && file_exists(public_path('Backend/serviceicon/' . $service->icon))) {
                unlink(public_path('Backend/serviceicon/' . $service->icon));
            }

            $icon = $request->file('icon');
            $iconName = time() . '.' . $icon->getClientOriginalExtension();

            $location = public_path('Backend/serviceicon/' . $iconName);

            Image::read($icon)->resize(32, 32)->save($location);

            $service->icon = $iconName;
        }

        $service->save();

        return redirect()->back()->with('success', 'Services updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Service $service)
    {
        if ($service->icon && file_exists(public_path('Backend/serviceicon/' . $service->icon))) {
            unlink(public_path('Backend/serviceicon/' . $service->icon));
        }

        $service->delete();
        return redirect()->route('service.index')->with('success', 'Services deleted successfully.');
    }
}
