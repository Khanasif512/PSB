<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CoursePageContent;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class CourseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $courses = Course::orderBy('id', 'desc')->get();
        $coursePage = CoursePageContent::query()->first()
            ?? new CoursePageContent(CoursePageContent::defaultAttributes());

        return view('backend.course.index', compact('courses', 'coursePage'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }
    public function view()
    {
        $courses = Course::query()
            ->orderByDesc('id')
            ->get();
        $coursePage = CoursePageContent::query()->first()
            ?? new CoursePageContent(CoursePageContent::defaultAttributes());

        return view('frontend.course.courseshow', compact('courses', 'coursePage'));
    }

    public function updatePageContent(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:80',
            'heading' => 'required|string|max:120',
            'highlight' => 'required|string|max:80',
            'description' => 'required|string|max:1000',
            'button_label' => 'required|string|max:80',
        ]);

        $coursePage = CoursePageContent::query()->first() ?? new CoursePageContent();
        $coursePage->fill($data);
        $coursePage->save();

        return redirect()->route('course.index')->with('success', 'Training page content updated.');
    }

    public function videos()
    {
        return view('frontend.videos.videos', [
            'videos' => Video::query()
                ->where('is_visible', true)
                ->orderByDesc('published_date')
                ->orderByDesc('id')
                ->get(),
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:50000',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,ppt,pptx|max:20480',
            'start' => 'nullable|date',
            'end' => 'nullable|date|after_or_equal:start',
        ]);

        $course = new Course();
        $course->title = $data['title'];
        $course->description = $data['description'];
        $course->start = $data['start'] ?? null;
        $course->end = $data['end'] ?? null;
        $this->storeCourseFile($request, $course);

        $course->save();

        return redirect()->back()->with('success', 'course Added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Course $course)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Course $course)
    {
        $editCourse = $course;
        $courses = Course::orderBy('id', 'desc')->get();

        $coursePage = CoursePageContent::query()->first()
            ?? new CoursePageContent(CoursePageContent::defaultAttributes());

        return view('backend.course.index', compact('courses', 'editCourse', 'coursePage'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:50000',
            'file' => 'nullable|file|mimes:pdf,jpg,jpeg,png,webp,doc,docx,ppt,pptx|max:20480',
            'start' => 'nullable|date',
            'end' => 'nullable|date|after_or_equal:start',
        ]);

        $course->title = $data['title'];
        $course->description = $data['description'];
        $course->start = $data['start'] ?? null;
        $course->end = $data['end'] ?? null;
        $previousFile = $course->file;
        $this->storeCourseFile($request, $course);

        $course->save();
        if ($previousFile !== $course->file) {
            $this->deleteCourseFile($previousFile);
        }

        return redirect()->back()->with('success', 'Course updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Course $course)
    {
        $file = $course->file;
        $course->delete();
        $this->deleteCourseFile($file);

        return redirect()->route('course.index')->with('success', 'Course deleted successfully.');
    }

    private function storeCourseFile(Request $request, Course $course): void
    {
        if (!$request->hasFile('file')) {
            return;
        }

        $directory = public_path('Backend/coursefile');
        File::ensureDirectoryExists($directory);
        $file = $request->file('file');
        $filename = Str::uuid()->toString() . '.' . $file->extension();
        $file->move($directory, $filename);

        $course->file = $filename;
    }

    private function deleteCourseFile(?string $filename): void
    {
        if (!$filename || basename($filename) !== $filename) {
            return;
        }

        $path = public_path('Backend/coursefile' . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
