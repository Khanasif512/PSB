<?php

namespace App\Http\Controllers;


use App\Models\Notice;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class NoticeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $notices =  Notice::orderBy('id', 'desc')->get();
        return view('backend.notice.index', compact('notices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function noticeview(){
        $notices=Notice::orderby('id','desc')->get();
        return view('frontend.notice.allnotice', compact('notices'));
    }

      public function noticedetails($slug)
    {
        $notice = Notice::where('slug', $slug)->firstOrFail();
        return view('frontend.notice.noticedetails', compact('notice'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'published_date' => 'required',
            'description' => 'required',
        ]);

        $notices = new Notice();
        $notices->title = $request->title;
        $notices->slug = Str::slug($request->title);
        $notices->published_date = $request->published_date;
        $notices->description = $request->description;

        if ($request->hasFile('image')) {
            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/noticeimage'), $imageName);
            $notices->image = $imageName;
        }

        $notices->save();

        return redirect()->back()->with('success', 'Notices Added successfully.');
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
        $editNotice = Notice::find($id);
        $notices = Notice::orderBy('id', 'desc')->get();

        return view('backend.notice.index', compact('notices', 'editNotice'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'title' => 'required',
            'published_date' => 'required',
            'description' => 'required',
        ]);

        $notices = Notice::find($id);
        $notices->title = $request->title;
        $notices->slug = Str::slug($request->title);
        $notices->published_date = $request->published_date;
        $notices->description = $request->description;

        if ($request->hasFile('image')) {
            if ($notices->image && file_exists(public_path('Backend/images/noticeimage/' . $notices->image))) {
                unlink(public_path('Backend/images/noticeimage/' . $notices->image));
            }

            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/noticeimage'), $imageName);
            $notices->image = $imageName;
        }

        $notices->save();

        return redirect()->back()->with('success', 'Notice Update successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $notices = Notice::find($id);
        if ($notices->image && file_exists(public_path('Backend/images/noticeimage/' . $notices->image))) {
            unlink(public_path('Backend/images/noticeimage/' . $notices->image));
        }
        $notices->delete();
        return redirect()->route('notice.index')->with('success', 'Notice deleted successfully.');
    }
}
