<?php

namespace App\Http\Controllers;

use App\Models\Event;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;

class BlogController extends Controller
{
    public function index()
    {
        $stories = Event::query()
            ->orderByDesc('published_date')
            ->orderByDesc('id')
            ->get()
            ->map(static function (Event $event): array {
                $description = Str::squish(html_entity_decode(
                    strip_tags((string) $event->description),
                    ENT_QUOTES | ENT_HTML5,
                    'UTF-8'
                ));
                $category = trim((string) $event->type) ?: 'Community';

                return [
                    'event' => $event,
                    'title' => (string) $event->title,
                    'category' => $category,
                    'category_key' => Str::slug($category),
                    'date' => $event->published_date ? Carbon::parse($event->published_date) : null,
                    'excerpt' => $description !== ''
                        ? Str::words($description, 34, '…')
                        : 'A look back at the ideas and connections shared across the PSB community.',
                    'reading_minutes' => max(1, (int) ceil(str_word_count($description) / 200)),
                    'image' => $event->image
                        ? asset('Backend/images/eventimage/' . $event->image)
                        : null,
                ];
            });

        $featuredStory = $stories->first();
        $archiveStories = $stories->skip(1)->values();
        $topics = $archiveStories->pluck('category')->unique()->values();

        return view('frontend.blog.index', compact('featuredStory', 'archiveStories', 'topics'));
    }
}
