<?php

use App\Models\Backend\About;
use App\Models\User;

it('allows administrators to edit public About page sections without losing the existing story', function () {
    $about = new About();
    $about->title = 'Professionals Society of Bangladesh (PSB)';
    $about->description = '<p>The society story remains available.</p>';
    $about->save();

    $content = About::pageContentDefaults();
    $content['hero']['title'] = 'About our network';
    $content['audience']['cards'][0]['title'] = 'Practitioners';
    $content['journey']['items'][1]['title'] = 'Research and insight';
    $content['pillars']['items'][2]['title'] = 'Contribution';
    $content['join']['button_label'] = 'Join our community';

    $this->actingAs(User::factory()->create())
        ->get(route('about.index'))
        ->assertOk()
        ->assertSee('Hero section')
        ->assertSee('Join section')
        ->assertSee('name="page_content[hero][title]"', false);

    $this->from(route('about.index'))
        ->post(route('about.updateOrInsert'), [
            'title' => $about->title,
            'description' => $about->description,
            'page_content' => $content,
        ])
        ->assertRedirect(route('about.index'));

    expect(About::query()->firstOrFail()->page_content['hero']['title'])->toBe('About our network');

    $this->get(route('about.details'))
        ->assertOk()
        ->assertSee('About our network')
        ->assertSee('Practitioners')
        ->assertSee('Research and insight')
        ->assertSee('Contribution')
        ->assertSee('Join our community')
        ->assertSee('The society story remains available.');
});
