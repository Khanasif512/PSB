<?php

namespace App\Http\Controllers;

use App\Models\Event;
use App\Models\EventPageContent;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class EventController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events =  Event::orderBy('id', 'desc')->get();
        $storedPageContent = EventPageContent::query()->first();
        $pageContent = array_replace_recursive(
            EventPageContent::defaultContent(),
            $storedPageContent?->content ?? []
        );

        return view('backend.event.index', compact('events', 'pageContent'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    public function eventview()
    {
        $storedPageContent = EventPageContent::query()->first();
        $pageContent = array_replace_recursive(
            EventPageContent::defaultContent(),
            $storedPageContent?->content ?? []
        );
        $events = Event::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get();

        $upcomingEvents = $events
            ->filter(fn (Event $event) => $event->start_time && Carbon::parse($event->start_time)->isFuture())
            ->sortBy('start_time')
            ->values();
        $upcomingEventIds = $upcomingEvents->modelKeys();
        $pastEvents = $events
            ->reject(fn (Event $event) => in_array($event->getKey(), $upcomingEventIds, true))
            ->values();
        $eventsByYear = $pastEvents->groupBy(
            fn (Event $event) => $event->published_date
                ? Carbon::parse($event->published_date)->format('Y')
                : 'Undated'
        );

        return view('frontend.event.allevent', compact(
            'events',
            'upcomingEvents',
            'pastEvents',
            'eventsByYear',
            'pageContent'
        ));
    }

    public function updatePageContent(Request $request)
    {
        $data = $request->validate($this->pageContentRules(EventPageContent::defaultContent()));

        $pageContent = EventPageContent::query()->first() ?? new EventPageContent();
        $pageContent->content = array_replace_recursive(
            EventPageContent::defaultContent(),
            $data['content']
        );
        $pageContent->save();

        return redirect()->route('event.index')->with('success', 'Event page content updated.');
    }

    public function eventdetails($slug)
    {
        $event = Event::query()->where('slug', $slug)->first();

        if (!$event && ctype_digit((string) $slug)) {
            $event = Event::find($slug);
        }

        abort_if(!$event, 404);

        $storedPageContent = EventPageContent::query()->first();
        $pageContent = array_replace_recursive(
            EventPageContent::defaultContent(),
            $storedPageContent?->content ?? []
        );

        return view('frontend.event.eventdetails', compact('event', 'pageContent'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->validateEvent($request);

        $events = new Event();
        $this->fillEvent($events, $data);

        if ($request->hasFile('image')) {
            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/eventimage'), $imageName);
            $events->image = $imageName;
        }

        $events->save();

        return redirect()->back()->with('success', 'events Added successfully.');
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
        $editEvent = Event::findOrFail($id);
        $events = Event::orderBy('id', 'desc')->get();
        $storedPageContent = EventPageContent::query()->first();
        $pageContent = array_replace_recursive(
            EventPageContent::defaultContent(),
            $storedPageContent?->content ?? []
        );

        return view('backend.event.index', compact('events', 'editEvent', 'pageContent'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $data = $this->validateEvent($request);

        $events = Event::findOrFail($id);
        $this->fillEvent($events, $data);

        if ($request->hasFile('image')) {
            if ($events->image && file_exists(public_path('Backend/images/eventimage/' . $events->image))) {
                unlink(public_path('Backend/images/eventimage/' . $events->image));
            }

            $images = $request->file('image');
            $imageName = time() . '.' . $images->getClientOriginalExtension();
            $images->move(public_path('Backend/images/eventimage'), $imageName);
            $events->image = $imageName;
        }

        $events->save();

        return redirect()->back()->with('success', 'events Update successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $events = Event::findOrFail($id);
        if ($events->image && file_exists(public_path('Backend/images/eventimage/' . $events->image))) {
            unlink(public_path('Backend/images/eventimage/' . $events->image));
        }
        $events->delete();
        return redirect()->route('event.index')->with('success', 'events deleted successfully.');
    }

    private function validateEvent(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'published_date' => 'required|date',
            'start_time' => 'nullable|date',
            'end_time' => 'nullable|date',
            'description' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
        ]);

        if (!empty($data['start_time']) && !empty($data['end_time'])
            && Carbon::parse($data['end_time'])->lt(Carbon::parse($data['start_time']))) {
            throw ValidationException::withMessages([
                'end_time' => 'The event end time must be after its start time.',
            ]);
        }

        return $data;
    }

    private function fillEvent(Event $event, array $data): void
    {
        $event->title = $data['title'];
        $event->type = $data['type'] ?? null;
        $event->slug = Str::slug($data['title']);
        $event->published_date = $data['published_date'];
        $event->start_time = !empty($data['start_time']) ? Carbon::parse($data['start_time']) : null;
        $event->end_time = !empty($data['end_time']) ? Carbon::parse($data['end_time']) : null;
        $event->description = $data['description'];
    }

    private function pageContentRules(array $defaults, string $prefix = 'content'): array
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
}
