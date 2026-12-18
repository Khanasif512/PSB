<?php

namespace App\Http\Controllers;

use App\Models\Backend\About;
use App\Models\Backend\Home;
use App\Models\Event;
use App\Models\Gallery;
use App\Models\HomepageAudienceSection;
use App\Models\HomepageBangladeshFeature;
use App\Models\HomepageHeroSection;
use App\Models\HomepageMemberSection;
use App\Models\Member;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;
use Intervention\Image\Laravel\Facades\Image;
use Illuminate\Http\File;

class HomeController extends Controller
{
    private const HERO_ROUTES = [
        'about.details' => 'About us',
        'member.register' => 'Member registration',
        'member.show' => 'All members',
        'event.view' => 'Events',
        'course.view' => 'Training',
        'gallery.galleryview' => 'Gallery',
        'contact.page' => 'Contact page',
        'videos.view' => 'Videos',
    ];

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $homes = Home::orderBy('hero_order')->orderByDesc('id')->get();
        $about = About::first();
        $heroSection = HomepageHeroSection::query()->first()
            ?? new HomepageHeroSection(HomepageHeroSection::defaultAttributes($about?->description));
        $heroRoutes = self::HERO_ROUTES;

        return view('backend.home.index', compact('homes', 'heroSection', 'heroRoutes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create() {}
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
            'hero_order' => 'nullable|integer|min:0|max:65535',
            'hero_position' => ['required', Rule::in(['center', 'center top', 'center bottom'])],
            'hero_visible' => 'sometimes|boolean',
        ]);

        $home = new Home();
        $home->title = $request->title;
        $home->description = $request->description;
        $home->hero_visible = $request->boolean('hero_visible');
        $home->hero_order = $request->integer('hero_order', 0);
        $home->hero_position = $request->input('hero_position');

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $location = public_path('Backend/homeimage/' . $imageName);
            Image::read($image)->save($location);

            $home->image = $imageName;
        }

        $home->save();

        return redirect()->back()->with('success', 'Slider Added successfully.');
    }
    /**
     * Store a newly created resource in storage.
     */
    public function update(Request $request, Home $home)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
            'hero_order' => 'nullable|integer|min:0|max:65535',
            'hero_position' => ['required', Rule::in(['center', 'center top', 'center bottom'])],
            'hero_visible' => 'sometimes|boolean',
        ]);


        $home->title = $request->title;
        $home->description = $request->description;
        $home->hero_visible = $request->boolean('hero_visible');
        $home->hero_order = $request->integer('hero_order', 0);
        $home->hero_position = $request->input('hero_position');

        if ($request->hasFile('image')) {
            if ($home->image && file_exists(public_path('Backend/homeimage/' . $home->image))) {
                unlink(public_path('Backend/homeimage/' . $home->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();

            $location = public_path('Backend/homeimage/' . $imageName);

            \Intervention\Image\Laravel\Facades\Image::read($image)->save($location);

            $home->image = $imageName;
        }

        $home->save();

        return redirect()->back()->with('success', 'Slider updated successfully.');
    }

    public function updateHomepageHero(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:120',
            'heading_line_1' => 'required|string|max:140',
            'heading_line_2' => 'required|string|max:140',
            'description' => 'required|string|max:2000',
            'full_description' => 'required|string|max:5000',
            'details_label' => 'required|string|max:100',
            'read_more_label' => 'required|string|max:100',
            'read_more_route' => ['required', 'string', Rule::in(array_keys(self::HERO_ROUTES))],
            'primary_button_label' => 'required|string|max:100',
            'member_button_label' => 'required|string|max:100',
            'primary_route' => ['required', 'string', Rule::in(array_keys(self::HERO_ROUTES))],
            'member_route' => ['required', 'string', Rule::in(array_keys(self::HERO_ROUTES))],
            'secondary_button_label' => 'required|string|max:100',
            'secondary_route' => ['required', 'string', Rule::in(array_keys(self::HERO_ROUTES))],
            'visual_label' => 'required|string|max:120',
            'visual_logo' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'remove_visual_logo' => 'sometimes|boolean',
            'slide_interval' => 'required|integer|min:3|max:20',
            'is_visible' => 'sometimes|boolean',
            'show_eyebrow' => 'sometimes|boolean',
            'show_description' => 'sometimes|boolean',
            'show_full_description' => 'sometimes|boolean',
            'show_read_more' => 'sometimes|boolean',
            'show_primary_action' => 'sometimes|boolean',
            'show_secondary_action' => 'sometimes|boolean',
            'show_visual' => 'sometimes|boolean',
            'show_site_logo' => 'sometimes|boolean',
        ]);

        foreach ([
            'is_visible',
            'show_eyebrow',
            'show_description',
            'show_full_description',
            'show_read_more',
            'show_primary_action',
            'show_secondary_action',
            'show_visual',
            'show_site_logo',
        ] as $visibilityField) {
            $data[$visibilityField] = $request->boolean($visibilityField);
        }

        $heroSection = HomepageHeroSection::query()->first() ?? new HomepageHeroSection();
        $oldVisualLogoPath = $heroSection->visual_logo_path;

        if ($request->hasFile('visual_logo')) {
            $visualLogo = $request->file('visual_logo');
            $visualLogoName = 'hero-logo-' . Str::uuid() . '.' . $visualLogo->extension();
            $visualLogo->move(public_path('Backend/homeimage'), $visualLogoName);
            $data['visual_logo_path'] = $visualLogoName;
        } elseif ($request->boolean('remove_visual_logo')) {
            $data['visual_logo_path'] = null;
        }

        unset($data['visual_logo'], $data['remove_visual_logo']);
        $heroSection->fill($data);
        $heroSection->save();

        if ($oldVisualLogoPath && $oldVisualLogoPath !== $heroSection->visual_logo_path) {
            $oldVisualLogoFile = public_path('Backend/homeimage/' . basename($oldVisualLogoPath));
            if (is_file($oldVisualLogoFile)) {
                unlink($oldVisualLogoFile);
            }
        }

        return redirect()->route('home.index')->with('success', 'Homepage hero updated successfully.');
    }


    /**
     * Display the specified resource.
     */
    public function show(Home $home)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Home $home)
    {
        $editHome = $home;
        $homes = Home::orderBy('hero_order')->orderByDesc('id')->get();
        $about = About::first();
        $heroSection = HomepageHeroSection::query()->first()
            ?? new HomepageHeroSection(HomepageHeroSection::defaultAttributes($about?->description));
        $heroRoutes = self::HERO_ROUTES;

        return view('backend.home.index', compact('homes', 'editHome', 'heroSection', 'heroRoutes'));
    }

    /**
     * Update the specified resource in storage.
     */


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Home $home)
    {
        if ($home->image && file_exists(public_path('Backend/homeimage/' . $home->image))) {
            unlink(public_path('Backend/homeimage/' . $home->image));
        }

        $home->delete();
        return redirect()->route('home.index')->with('success', 'Slider deleted successfully.');
    }

    public function backendindex()
    {
        $settings = Setting::first();
        return view('backend.index', compact('settings'));
    }

    public function frontindex()
    {

        $abouts = About::first();
        $settings = Setting::first();
        $heroSection = HomepageHeroSection::query()->first()
            ?? new HomepageHeroSection(HomepageHeroSection::defaultAttributes($abouts?->description));
        $baners = Home::query()
            ->where('hero_visible', true)
            ->orderBy('hero_order')
            ->orderByDesc('id')
            ->get();
        $audienceSection = HomepageAudienceSection::query()->first()
            ?? new HomepageAudienceSection(HomepageAudienceSection::defaultAttributes());
        $bangladeshFeature = HomepageBangladeshFeature::query()->first()
            ?? new HomepageBangladeshFeature(HomepageBangladeshFeature::defaultAttributes());
        $memberSection = HomepageMemberSection::query()->first()
            ?? new HomepageMemberSection(HomepageMemberSection::defaultAttributes());
        $members = Member::query()
            ->where('is_homepage_visible', true)
            ->orderBy('homepage_order')
            ->orderByDesc('id')
            ->limit(max(1, (int) $memberSection->display_count))
            ->get();
        $notices = Notice::orderByDesc('published_date')->orderByDesc('id')->limit(4)->get();
        $events = Event::limit(7)->get();
        $galleries = Gallery::orderBy('id', 'desc')->limit(6)->get();
        $featuredVideos = Video::query()->homepageVideos()->get();
        return view('frontend.index', compact(
            'baners',
            'abouts',
            'settings',
            'heroSection',
            'audienceSection',
            'bangladeshFeature',
            'members',
            'memberSection',
            'notices',
            'events',
            'galleries',
            'featuredVideos'
        ));
    }
}
