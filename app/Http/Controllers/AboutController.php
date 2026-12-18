<?php

namespace App\Http\Controllers;

use App\Models\Backend\About;
use Illuminate\Http\Request;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\File;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $abouts =  About::first();
        $aboutPageContent = array_replace_recursive(
            About::pageContentDefaults(),
            $abouts?->page_content ?? []
        );

        return view('backend.about.index', compact('abouts', 'aboutPageContent'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function aboutdetails()
    {
        $aboutdetails = About::first();
        $aboutPageContent = array_replace_recursive(
            About::pageContentDefaults(),
            $aboutdetails?->page_content ?? []
        );

        return view('frontend.about.aboutdetails', compact('aboutdetails', 'aboutPageContent'));
    }

    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function updateOrInsert(Request $request)
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
        ];

        if ($request->has('page_content')) {
            $rules = array_merge($rules, $this->pageContentRules(About::pageContentDefaults()));
        }

        $data = $request->validate($rules);

        $abouts = About::first();

        if (!$abouts) {
            $abouts = new About();
        }

        $abouts->title = $data['title'];
        $abouts->description = $data['description'];

        if (isset($data['page_content'])) {
            $abouts->page_content = array_replace_recursive(
                About::pageContentDefaults(),
                $data['page_content']
            );
        }

        if ($request->hasFile('image')) {
            $imageName = time() . '.' . $request->file('image')->extension();
            $request->file('image')->move(public_path('Backend/aboutimage'), $imageName);
            $abouts->image = $imageName;
        }

        $abouts->save();

        return redirect()->back()->with('success', 'Data saved successfully!');
    }

    private function pageContentRules(array $defaults, string $prefix = 'page_content'): array
    {
        $rules = [];

        foreach ($defaults as $key => $value) {
            $field = $prefix . '.' . $key;
            if (is_array($value)) {
                $rules[$field] = 'required|array|size:' . count($value);
                $rules = array_merge($rules, $this->pageContentRules($value, $field));
            } else {
                $rules[$field] = 'required|string|max:3000';
            }
        }

        return $rules;
    }
    public function store(Request $request) {}

    /**
     * Display the specified resource.
     */
    public function show(About $about)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(About $about) {}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, About $about) {}

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(About $about) {}
}
