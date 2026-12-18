<?php

use App\Models\User;
use App\Models\Video;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;

it('allows administrators to manage and feature videos on the homepage', function () {
    $admin = User::factory()->create();

    $this->actingAs($admin)
        ->post(route('video.store'), [
            'title' => 'PSB community highlights',
            'presenter' => 'Professionals Society of Bangladesh presents',
            'description' => 'Stories from our latest gathering.',
            'video_url' => 'https://youtu.be/AbCdEfGhIjK',
            'published_date' => '2026-10-22',
            'event_date' => '2026-10-09',
            'venue' => 'Dhaka',
            'duration' => '2 min 21 s',
            'related_event_url' => 'https://example.test/events/annual-gathering',
            'related_event_label' => 'The gathering',
            'is_featured' => 1,
            'is_visible' => 1,
        ])
        ->assertRedirect(route('video.index'));

    $video = Video::query()->firstOrFail();
    expect($video->is_featured)->toBeTrue()
        ->and($video->embed_url)->toBe('https://www.youtube-nocookie.com/embed/AbCdEfGhIjK?autoplay=1&rel=0');

    $html = view('frontend.includes.featured-film', ['featuredVideos' => collect([$video])])->render();
    expect($html)->toContain('PSB community highlights')
        ->and($html)->toContain('data-video-kind="embed"')
        ->and($html)->toContain('href="https://example.test/events/annual-gathering"')
        ->and($html)->toContain('The gathering');
});

it('keeps only one pinned video and hides unpublished videos from public pages', function () {
    $oldFeatured = Video::query()->create([
        'title' => 'Older film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://vimeo.com/123456789',
        'published_date' => '2026-01-01',
        'is_featured' => true,
        'is_visible' => true,
    ]);

    $this->actingAs(User::factory()->create())
        ->post(route('video.store'), [
            'title' => 'New featured film',
            'presenter' => 'PSB presents',
            'video_url' => 'https://www.youtube.com/watch?v=AbCdEfGhIjK',
            'published_date' => '2026-10-22',
            'is_featured' => 1,
            'is_visible' => 1,
        ])
        ->assertRedirect(route('video.index'));

    expect($oldFeatured->fresh()->is_featured)->toBeFalse();

    $hiddenVideo = Video::query()->create([
        'title' => 'Private film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/ZyXwVuTsRqP',
        'published_date' => '2026-10-23',
        'is_visible' => false,
    ]);

    $response = $this->get(route('videos.view'))
        ->assertOk()
        ->assertSee('<title>Videos | Professionals Society of Bangladesh</title>', false)
        ->assertSee('psb-videos-route', false)
        ->assertSee('VIDEOS')
        ->assertSee('PSB gatherings on film: people, ideas')
        ->assertSee('PSB videos')
        ->assertSee('Every gathering,')
        ->assertSee('Every gathering, on film')
        ->assertSee('psb-videos-hero-support', false)
        ->assertSee('Play the newest')
        ->assertSee('data-psb-video-play', false)
        ->assertSee('data-psb-video-dialog', false)
        ->assertSee('New featured film')
        ->assertDontSee('Private film');

    expect(substr_count($response->getContent(), 'data-psb-film-wall-row'))->toBe(4);
});

it('shows a useful empty state when no public videos exist', function () {
    $response = $this->get(route('videos.view'))
        ->assertOk()
        ->assertSee('Our next film is')
        ->assertSee('Explore PSB events')
        ->assertDontSee('data-video-card', false);

    expect(substr_count($response->getContent(), 'data-psb-film-wall-row'))->toBe(4)
        ->and($response->getContent())->toContain('Community stories');
});

it('omits duplicated descriptions copied from another network from video cards', function () {
    $description = 'The network’s gatherings on film, from HREN’s YouTube channel: the rooms, the stage and the people, a couple of minutes at a time.';

    Video::query()->create([
        'title' => 'PSB community stories',
        'presenter' => 'Professionals Society of Bangladesh presents',
        'description' => $description . $description,
        'video_url' => 'https://youtu.be/AbCdEfGhIjK',
        'published_date' => '2026-10-22',
        'is_visible' => true,
    ]);

    $this->get(route('videos.view'))
        ->assertOk()
        ->assertSee('PSB community stories')
        ->assertDontSee('HREN’s YouTube channel');
});

it('uses the newest visible video when no video is explicitly featured', function () {
    $olderVideo = Video::query()->create([
        'title' => 'Older film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/AbCdEfGhIjK',
        'published_date' => '2026-10-01',
        'is_visible' => true,
    ]);
    $newestVideo = Video::query()->create([
        'title' => 'Latest upload',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/ZyXwVuTsRqP',
        'published_date' => '2026-10-22',
        'is_visible' => true,
    ]);
    Video::query()->create([
        'title' => 'Hidden upload',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/QwErTyUiOpA',
        'published_date' => '2026-10-23',
        'is_visible' => false,
    ]);

    expect(Video::query()->homepageVideos()->first()->is($newestVideo))->toBeTrue();

    $olderVideo->update(['is_featured' => true]);
    expect(Video::query()->homepageVideos()->first()->is($olderVideo))->toBeTrue();
});

it('rejects unsupported video URLs', function () {
    $this->actingAs(User::factory()->create())
        ->from(route('video.index'))
        ->post(route('video.store'), [
            'title' => 'Invalid video',
            'presenter' => 'PSB presents',
            'video_url' => 'https://example.test/not-a-video',
            'published_date' => '2026-10-22',
            'is_visible' => 1,
        ])
        ->assertSessionHasErrors('video_url');

    expect(Video::query()->count())->toBe(0);
});

it('supports Vimeo and direct MP4 playback sources', function () {
    $vimeo = new Video(['video_url' => 'https://vimeo.com/123456789']);
    $mp4 = new Video(['video_url' => 'https://media.example.test/psb-film.mp4?download=1']);

    expect(Video::supportsVideoUrl($vimeo->video_url))->toBeTrue()
        ->and($vimeo->embed_url)->toBe('https://player.vimeo.com/video/123456789?autoplay=1')
        ->and(Video::supportsVideoUrl($mp4->video_url))->toBeTrue()
        ->and($mp4->isDirectVideo())->toBeTrue()
        ->and($mp4->embed_url)->toBe($mp4->video_url)
        ->and(Video::supportsVideoUrl('https://vimeo.com.evil.test/123456789'))->toBeFalse();
});

it('renders both configured film stills for the homepage crossfade', function () {
    $video = Video::query()->create([
        'title' => 'Community stories',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/AbCdEfGhIjK',
        'thumbnail' => 'film-still-1.webp',
        'secondary_thumbnail' => 'film-still-2.webp',
        'published_date' => '2026-10-22',
        'is_visible' => true,
    ]);

    $html = view('frontend.includes.featured-film', ['featuredVideos' => collect([$video])])->render();

    expect(substr_count($html, '<div class="psb-film-still"'))->toBe(2)
        ->and($html)->toContain(asset('Backend/videoimage/film-still-1.webp'))
        ->and($html)->toContain(asset('Backend/videoimage/film-still-2.webp'))
        ->and($html)->toContain('data-shown');
});

it('renders every visible video as a synchronized homepage carousel slide', function () {
    $pinnedVideo = Video::query()->create([
        'title' => 'Featured PSB film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/AbCdEfGhIjK',
        'thumbnail' => 'featured-still.webp',
        'published_date' => '2026-10-01',
        'is_featured' => true,
        'is_visible' => true,
    ]);
    $latestVideo = Video::query()->create([
        'title' => 'Latest PSB film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/ZyXwVuTsRqP',
        'thumbnail' => 'latest-still.webp',
        'published_date' => '2026-10-22',
        'event_date' => '2026-10-20',
        'venue' => 'Dhaka',
        'duration' => '3 min',
        'is_visible' => true,
    ]);
    Video::query()->create([
        'title' => 'Hidden PSB film',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/QwErTyUiOpA',
        'published_date' => '2026-10-23',
        'is_visible' => false,
    ]);

    $videos = Video::query()->homepageVideos()->get();
    $html = view('frontend.includes.featured-film', ['featuredVideos' => $videos])->render();

    expect($videos->modelKeys())->toBe([$pinnedVideo->id, $latestVideo->id])
        ->and(substr_count($html, 'data-psb-film-video-slide'))->toBe(2)
        ->and(substr_count($html, 'data-psb-film-copy-slide'))->toBe(2)
        ->and($html)->toContain('Featured PSB film')
        ->and($html)->toContain('Latest PSB film')
        ->and($html)->toContain('<button class="psb-film-control" type="button" data-psb-film-next')
        ->and($html)->toContain('<button class="psb-film-control" type="button" data-psb-film-toggle')
        ->and($html)->toContain('inert aria-hidden="true"')
        ->and($html)->toContain('href="' . route('event.view') . '"')
        ->and($html)->toContain('<span>The gathering</span>')
        ->and($html)->toContain('data-video-title="Latest PSB film"')
        ->and($html)->toContain('2026-10-20')
        ->and($html)->not->toContain('Hidden PSB film');
});

it('stores and removes the optional alternate still through the admin form', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('video.store'), [
            'title' => 'Film with alternate still',
            'presenter' => 'PSB presents',
            'video_url' => 'https://youtu.be/AbCdEfGhIjK',
            'thumbnail' => UploadedFile::fake()->image('poster.jpg'),
            'secondary_thumbnail' => UploadedFile::fake()->image('alternate.jpg'),
            'published_date' => '2026-10-22',
            'is_visible' => 1,
        ])
        ->assertRedirect(route('video.index'));

    $video = Video::query()->firstOrFail();
    $thumbnailPaths = [
        public_path('Backend/videoimage/' . $video->thumbnail),
        public_path('Backend/videoimage/' . $video->secondary_thumbnail),
    ];

    expect(File::exists($thumbnailPaths[0]))->toBeTrue()
        ->and(File::exists($thumbnailPaths[1]))->toBeTrue();

    $this->delete(route('video.delete', $video))
        ->assertRedirect(route('video.index'));

    expect(File::exists($thumbnailPaths[0]))->toBeFalse()
        ->and(File::exists($thumbnailPaths[1]))->toBeFalse();
});

it('allows administrators to update and remove videos', function () {
    $video = Video::query()->create([
        'title' => 'Draft video',
        'presenter' => 'PSB presents',
        'video_url' => 'https://youtu.be/AbCdEfGhIjK',
        'published_date' => '2026-10-22',
        'is_visible' => true,
    ]);

    $this->actingAs(User::factory()->create())
        ->put(route('video.update', $video), [
            'title' => 'Updated community film',
            'presenter' => 'PSB presents',
            'description' => 'An updated film description.',
            'video_url' => 'https://youtu.be/AbCdEfGhIjK',
            'published_date' => '2026-10-23',
            'is_featured' => 1,
            'is_visible' => 1,
        ])
        ->assertRedirect(route('video.index'));

    expect($video->fresh()->title)->toBe('Updated community film')
        ->and($video->fresh()->is_featured)->toBeTrue();

    $this->delete(route('video.delete', $video))
        ->assertRedirect(route('video.index'));

    expect(Video::query()->whereKey($video->id)->exists())->toBeFalse();
});
