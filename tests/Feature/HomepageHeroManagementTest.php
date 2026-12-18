<?php

use App\Models\HomepageHeroSection;
use App\Models\Backend\Home;
use App\Models\User;
use Illuminate\Http\UploadedFile;

it('allows administrators to upload and remove a hero-specific logo', function () {
    $admin = User::factory()->create();
    $payload = HomepageHeroSection::defaultAttributes();
    $payload['visual_logo'] = UploadedFile::fake()->image('hero-logo.png', 40, 40);
    $storedPath = null;

    try {
        $this->actingAs($admin)
            ->put(route('home.hero.update'), $payload)
            ->assertRedirect(route('home.index'));

        $hero = HomepageHeroSection::query()->firstOrFail();
        $storedPath = $hero->visual_logo_path;

        expect($storedPath)->not->toBeNull()
            ->and(is_file(public_path('Backend/homeimage/' . $storedPath)))->toBeTrue();

        $this->get(route('home.index'))
            ->assertOk()
            ->assertSee(asset('Backend/homeimage/' . $storedPath), false);

        $removePayload = HomepageHeroSection::defaultAttributes();
        $removePayload['remove_visual_logo'] = 1;

        $this->actingAs($admin)
            ->put(route('home.hero.update'), $removePayload)
            ->assertRedirect(route('home.index'));

        $hero->refresh();

        expect($hero->visual_logo_path)->toBeNull()
            ->and(is_file(public_path('Backend/homeimage/' . $storedPath)))->toBeFalse();

        $storedPath = null;
    } finally {
        if ($storedPath) {
            $storedLogoFile = public_path('Backend/homeimage/' . basename($storedPath));
            if (is_file($storedLogoFile)) {
                unlink($storedLogoFile);
            }
        }
    }
});

it('allows administrators to manage homepage hero content, links, and visibility', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('home.hero.update'), [
            'eyebrow' => 'PSB network',
            'heading_line_1' => 'Connect people.',
            'heading_line_2' => 'Move Bangladesh.',
            'description' => 'A professional community.',
            'full_description' => 'A longer introduction to PSB.',
            'details_label' => 'More about the network',
            'read_more_label' => 'About PSB',
            'read_more_route' => 'about.details',
            'primary_button_label' => 'Register',
            'member_button_label' => 'Open member area',
            'primary_route' => 'member.register',
            'member_route' => 'member.show',
            'secondary_button_label' => 'See events',
            'secondary_route' => 'event.view',
            'visual_label' => 'PSB community',
            'slide_interval' => 8,
            'is_visible' => 1,
            'show_eyebrow' => 1,
            'show_description' => 1,
            'show_full_description' => 0,
            'show_read_more' => 1,
            'show_primary_action' => 1,
            'show_secondary_action' => 0,
            'show_visual' => 1,
            'show_site_logo' => 0,
        ])
        ->assertRedirect(route('home.index'));

    $hero = HomepageHeroSection::query()->firstOrFail();

    expect($hero->heading_line_1)->toBe('Connect people.')
        ->and($hero->heading_line_2)->toBe('Move Bangladesh.')
        ->and($hero->primary_route)->toBe('member.register')
        ->and($hero->slide_interval)->toBe(8)
        ->and($hero->is_visible)->toBeTrue()
        ->and($hero->show_full_description)->toBeFalse()
        ->and($hero->show_secondary_action)->toBeFalse()
        ->and($hero->show_site_logo)->toBeFalse();
});

it('rejects hero destinations that are not in the approved route list', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('home.hero.update'), [
            'eyebrow' => 'PSB network',
            'heading_line_1' => 'Connect people.',
            'heading_line_2' => 'Move Bangladesh.',
            'description' => 'A professional community.',
            'full_description' => 'A longer introduction to PSB.',
            'details_label' => 'More about the network',
            'read_more_label' => 'About PSB',
            'read_more_route' => 'javascript:alert(1)',
            'primary_button_label' => 'Register',
            'member_button_label' => 'Open member area',
            'primary_route' => 'member.register',
            'member_route' => 'member.show',
            'secondary_button_label' => 'See events',
            'secondary_route' => 'event.view',
            'visual_label' => 'PSB community',
            'slide_interval' => 8,
        ])
        ->assertSessionHasErrors(['read_more_route']);

    expect(HomepageHeroSection::query()->count())->toBe(0);
});

it('keeps hero settings available when editing a background slide', function () {
    $home = Home::create([
        'title' => 'Homepage slide',
        'description' => 'A background image',
    ]);

    $this->actingAs(User::factory()->create())
        ->get(route('home.edit', $home))
        ->assertOk()
        ->assertSee('Homepage hero content and display')
        ->assertSee('hero-primary-route')
        ->assertSee('hero-visual-logo');
});
