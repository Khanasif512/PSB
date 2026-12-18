<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use Illuminate\Http\Request;

class GalleryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $galleries = Gallery::orderBy('id', 'desc')->get();
        return view('backend.gallery.index', compact('galleries'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    public function galleryview(){

        $galleries = Gallery::orderBy('id', 'desc')->get();
        return view('frontend.gallery.galleryview', compact('galleries'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $gallery = new Gallery();
        $gallery->title = $request->title;
        $gallery->description = $request->description;

        if ($request->hasFile('image')) {
            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/galleryimage'), $imageName);
            $gallery->image = $imageName;
        }

        $gallery->save();

        return redirect()->back()->with('success', 'gallery Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $editGallery = Gallery::find($id);
        $galleries = Gallery::orderBy('id', 'desc')->get();

        return view('backend.gallery.index', compact('galleries', 'editGallery'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'description' => 'required',
        ]);

        $gallery = Gallery::find($id);
        $gallery->title = $request->title;
        $gallery->description = $request->description;

        if ($request->hasFile('image')) {
              if ($gallery->image && file_exists(public_path('Backend/images/galleryimage/' . $gallery->image))) {
                unlink(public_path('Backend/images/galleryimage/' . $gallery->image));
            }

            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/galleryimage'), $imageName);
            $gallery->image = $imageName;
        }

        $gallery->save();

        return redirect()->back()->with('success', 'gallery Added successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $gallery = Gallery::find($id);
        if ($gallery->image && file_exists(public_path('Backend/images/eventimage/' . $gallery->image))) {
            unlink(public_path('Backend/images/galleryimage/' . $gallery->image));
        }
        $gallery->delete();
        return redirect()->route('gallery.index')->with('success', 'image deleted successfully.');
   
    }
}
