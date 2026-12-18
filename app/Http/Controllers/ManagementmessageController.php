<?php

namespace App\Http\Controllers;

use App\Models\Backend\ManagementMessage;
use Illuminate\Http\Request;

class ManagementmessageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $managementmessages =  ManagementMessage::orderBy('id', 'desc')->get();
        return view('backend.managementmessage.index', compact('managementmessages'));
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
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'designation' => 'required',
            'organization' => 'required',
            'message' => 'required',
            'image' => 'nullable|image',
        ]);

        $mmessage = new ManagementMessage();
        $mmessage->name = $request->name;
        $mmessage->email = $request->email;
        $mmessage->phone = $request->phone;
        $mmessage->designation = $request->designation;
        $mmessage->organization = $request->organization;
        $mmessage->message = $request->message;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Backend/managementimage/'), $imageName);
            $mmessage->image = $imageName;
        }

        $mmessage->save();

        return redirect()->back()->with('success', 'Management Message Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show( $id)
    {
        $mmessages = ManagementMessage::find($id);
        return view('frontend.managementmessage.managementmessagedetails',compact('mmessages'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $editmmessage = ManagementMessage::find($id);
        $managementmessages =  ManagementMessage::orderBy('id', 'desc')->get();
        return view('backend.managementmessage.index', compact('managementmessages', 'editmmessage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required',
            'phone' => 'required',
            'designation' => 'required',
            'organization' => 'required',
            'message' => 'required',
            'image' => 'nullable|image',
        ]);

        $mmessage = ManagementMessage::find($id);
        $mmessage->name = $request->name;
        $mmessage->email = $request->email;
        $mmessage->phone = $request->phone;
        $mmessage->designation = $request->designation;
        $mmessage->organization = $request->organization;
        $mmessage->message = $request->message;

        if ($request->hasFile('image')) {
            if ($mmessage->image && file_exists(public_path('Backend/managementimage/' . $mmessage->image))) {
                unlink(public_path('Backend/managementimage/' . $mmessage->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('Backend/managementimage/'), $imageName);
            $mmessage->image = $imageName;

            $mmessage->image = $imageName;
        }

        $mmessage->save();

        return redirect()->back()->with('success', 'Management Message updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
         $mmessage = ManagementMessage::find($id);
         if ($mmessage->image && file_exists(public_path('Backend/managementimage/' . $mmessage->image))) {
            unlink(public_path('Backend/managementimage/' . $mmessage->image));
        }

        $mmessage->delete();
        return redirect()->route('mmessage.index')->with('success', 'Management Message deleted successfully.');
    }
}
