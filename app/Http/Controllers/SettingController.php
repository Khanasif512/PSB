<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
         $settings =  Setting::first();
        return view('backend.settings.index', compact('settings'));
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
     public function updateOrInsert(Request $request)
    {
        // $request->validate([
        //     'name' => 'required',
        //     'description' => 'required',
        //     'image' => 'nullable|image',
        // ]);

        $settings = Setting::first();

        if (!$settings) {
            $settings = new Setting();
        }

        $settings->site_name = $request->site_name;
        $settings->phone = $request->phone;
        $settings->email = $request->email;
        $settings->map = $request->map;
        $settings->address = $request->address;
        $settings->facebook = $request->facebook;
        $settings->instagram = $request->instagram;
        $settings->linkedin = $request->linkedin;
        $settings->twitter = $request->twitter;

        if ($request->hasFile('logo')) {
            $imageName = time() . '.' . $request->logo->extension();
            $request->logo->move(public_path('Backend/settingsimage'), $imageName);
            $settings->logo = $imageName;
        }
        if ($request->hasFile('favicon')) {
            $imageName = time() . '.' . $request->favicon->extension();
            $request->favicon->move(public_path('Backend/settingsimage'), $imageName);
            $settings->favicon = $imageName;
        }

        $settings->save();

        return redirect()->back()->with('success', 'Data saved successfully!');
    }
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(Setting $setting)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Setting $setting)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Setting $setting)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Setting $setting)
    {
        //
    }
}
