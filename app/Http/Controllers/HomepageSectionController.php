<?php

namespace App\Http\Controllers;

use App\Models\Gallery;
use App\Models\HomepageAudienceSection;
use App\Models\HomepageBangladeshFeature;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class HomepageSectionController extends Controller
{
    private const ACTIONS = [
        'member.register' => 'Member registration',
        'member.show' => 'All members',
        'event.view' => 'Events',
        'course.view' => 'Training',
        'gallery.galleryview' => 'Gallery',
        'contact.section' => 'Contact section',
    ];

    public function index()
    {
        $audienceSection = HomepageAudienceSection::query()->first()
            ?? new HomepageAudienceSection(HomepageAudienceSection::defaultAttributes());
        $bangladeshFeature = HomepageBangladeshFeature::query()->first()
            ?? new HomepageBangladeshFeature(HomepageBangladeshFeature::defaultAttributes());
        $galleryPreview = Gallery::query()->orderByDesc('id')->first();
        $actionLabels = self::ACTIONS;

        return view('backend.homepage-sections.index', compact(
            'audienceSection',
            'bangladeshFeature',
            'galleryPreview',
            'actionLabels'
        ));
    }

    public function updateAudience(Request $request)
    {
        $data = $request->validate([
            'eyebrow' => 'required|string|max:80',
            'heading' => 'required|string|max:120',
            'highlight' => 'required|string|max:80',
            'description' => 'nullable|string|max:1000',
            'sector_label' => 'required|string|max:80',
            'sector_note' => 'nullable|string|max:255',
            'sectors' => 'required|string|max:3000',
            'professionals_label' => 'required|string|max:80',
            'professionals_heading' => 'required|string|max:120',
            'professionals_points' => 'required|string|max:2000',
            'professionals_button_label' => 'required|string|max:80',
            'professionals_action' => ['required', 'string', Rule::in(array_keys(self::ACTIONS))],
            'organizations_label' => 'required|string|max:80',
            'organizations_heading' => 'required|string|max:120',
            'organizations_points' => 'required|string|max:2000',
            'organizations_button_label' => 'required|string|max:80',
            'organizations_action' => ['required', 'string', Rule::in(array_keys(self::ACTIONS))],
            'is_visible' => 'sometimes|boolean',
        ]);

        $data['sectors'] = $this->linesFromTextarea($data['sectors'], 'sectors', 16);
        $data['professionals_points'] = $this->linesFromTextarea(
            $data['professionals_points'],
            'professionals_points',
            8
        );
        $data['organizations_points'] = $this->linesFromTextarea(
            $data['organizations_points'],
            'organizations_points',
            8
        );
        $data['is_visible'] = $request->boolean('is_visible');

        $section = HomepageAudienceSection::query()->first() ?? new HomepageAudienceSection();
        $section->fill($data);
        $section->save();

        return redirect()->route('homepage-sections.index')
            ->with('success', 'Homepage membership section updated.');
    }

    public function updateBangladeshFeature(Request $request)
    {
        $data = $request->validate([
            'heading_line_1' => 'required|string|max:120',
            'heading_line_2' => 'required|string|max:120',
            'image_alt' => 'nullable|string|max:255',
            'image_position' => [
                'required',
                Rule::in(['center 42%', 'center center', 'center top', 'center bottom']),
            ],
            'image' => 'nullable|image|mimes:jpeg,jpg,png,webp|max:5120',
            'remove_image' => 'sometimes|boolean',
            'is_visible' => 'sometimes|boolean',
        ]);

        $feature = HomepageBangladeshFeature::query()->first() ?? new HomepageBangladeshFeature();
        $previousImage = $feature->image_path;
        $data['is_visible'] = $request->boolean('is_visible');

        if ($request->hasFile('image')) {
            $directory = public_path('Frontend/assets/img/homepage');
            File::ensureDirectoryExists($directory);
            $filename = Str::uuid()->toString() . '.' . $request->file('image')->extension();
            $request->file('image')->move($directory, $filename);
            $data['image_path'] = $filename;
        } elseif ($request->boolean('remove_image')) {
            $data['image_path'] = null;
        }

        unset($data['image'], $data['remove_image']);
        $feature->fill($data);
        $feature->save();

        if ($previousImage && $previousImage !== $feature->image_path) {
            $this->deleteFeatureImage($previousImage);
        }

        return redirect()->route('homepage-sections.index')
            ->with('success', 'Bangladesh feature section updated.');
    }

    private function linesFromTextarea(string $value, string $field, int $maximum): array
    {
        $lines = preg_split('/\r\n|\r|\n/', $value) ?: [];
        $lines = array_values(array_filter(array_map('trim', $lines), static fn (string $line): bool => $line !== ''));

        if (!$lines) {
            throw ValidationException::withMessages([$field => 'Enter at least one item.']);
        }

        if (count($lines) > $maximum) {
            throw ValidationException::withMessages([
                $field => "Enter no more than {$maximum} lines.",
            ]);
        }

        foreach ($lines as $line) {
            if (Str::length($line) > 120) {
                throw ValidationException::withMessages([
                    $field => 'Each line must be 120 characters or fewer.',
                ]);
            }
        }

        return $lines;
    }

    private function deleteFeatureImage(?string $filename): void
    {
        if (!$filename || basename($filename) !== $filename) {
            return;
        }

        $path = public_path('Frontend/assets/img/homepage' . DIRECTORY_SEPARATOR . $filename);
        if (File::exists($path)) {
            File::delete($path);
        }
    }
}
