<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class VideoController extends Controller
{
    private const THUMBNAIL_FIELDS = ['thumbnail', 'secondary_thumbnail'];

    public function index()
    {
        return view('backend.video.index', [
            'videos' => Video::query()->orderByDesc('published_date')->orderByDesc('id')->get(),
        ]);
    }

    public function edit(Video $video)
    {
        return view('backend.video.index', [
            'videos' => Video::query()->orderByDesc('published_date')->orderByDesc('id')->get(),
            'editVideo' => $video,
        ]);
    }

    public function store(Request $request)
    {
        $data = $this->validatedData($request);
        $video = new Video();
        $this->persist($request, $video, $data);

        return redirect()->route('video.index')->with('success', 'Video added successfully.');
    }

    public function update(Request $request, Video $video)
    {
        $data = $this->validatedData($request);
        $oldThumbnails = [];
        foreach (self::THUMBNAIL_FIELDS as $field) {
            $oldThumbnails[$field] = $video->{$field};
        }
        $this->persist($request, $video, $data);

        foreach (self::THUMBNAIL_FIELDS as $field) {
            if ($oldThumbnails[$field] && $oldThumbnails[$field] !== $video->{$field}) {
                $this->removeThumbnail($oldThumbnails[$field]);
            }
        }

        return redirect()->route('video.index')->with('success', 'Video updated successfully.');
    }

    public function destroy(Video $video)
    {
        $thumbnails = array_filter(array_map(fn ($field) => $video->{$field}, self::THUMBNAIL_FIELDS));
        $video->delete();

        foreach ($thumbnails as $thumbnail) {
            $this->removeThumbnail($thumbnail);
        }

        return redirect()->route('video.index')->with('success', 'Video deleted successfully.');
    }

    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'presenter' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'video_url' => 'required|url:http,https|max:2048',
            'thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
            'secondary_thumbnail' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:8192',
            'published_date' => 'required|date',
            'event_date' => 'nullable|date',
            'venue' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:40',
            'related_event_url' => 'nullable|url:http,https|max:2048',
            'related_event_label' => 'nullable|string|max:100',
            'is_featured' => 'sometimes|boolean',
            'is_visible' => 'sometimes|boolean',
        ]);

        if (!Video::supportsVideoUrl($data['video_url'])) {
            throw ValidationException::withMessages([
                'video_url' => 'Use a YouTube, Vimeo, or direct MP4 video URL.',
            ]);
        }

        $data['is_featured'] = $request->boolean('is_featured');
        $data['is_visible'] = $request->boolean('is_visible');
        if (!$data['is_visible']) {
            $data['is_featured'] = false;
        }

        return $data;
    }

    private function persist(Request $request, Video $video, array $data): void
    {
        foreach (self::THUMBNAIL_FIELDS as $field) {
            if (!$request->hasFile($field)) {
                continue;
            }

            $directory = public_path('Backend/videoimage');
            File::ensureDirectoryExists($directory);

            $thumbnail = $request->file($field);
            $thumbnailName = Str::uuid() . '.' . $thumbnail->extension();
            $thumbnail->move($directory, $thumbnailName);
            $data[$field] = $thumbnailName;
        }

        if ($data['is_featured']) {
            Video::query()->whereKeyNot($video->getKey())->update(['is_featured' => false]);
        }

        $video->fill($data);
        $video->save();
    }

    private function removeThumbnail(string $thumbnail): void
    {
        $path = public_path('Backend/videoimage/' . basename($thumbnail));
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
