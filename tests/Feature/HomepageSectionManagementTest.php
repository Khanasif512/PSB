<?php

use App\Models\HomepageAudienceSection;
use App\Models\HomepageBangladeshFeature;
use App\Models\User;

it('allows administrators to manage the Membership story and audience cards', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('homepage-sections.audience.update'), [
            'eyebrow' => 'Join the community',
            'heading' => 'Build better workplaces.',
            'highlight' => 'Together.',
            'description' => 'A nationwide network for people professionals.',
            'sector_label' => 'Across industries',
            'sector_note' => 'Connecting professionals around Bangladesh.',
            'sectors' => "Banking\nTechnology\nManufacturing",
            'professionals_label' => 'For practitioners',
            'professionals_heading' => 'Learn from each other',
            'professionals_points' => "Meet peers\nShare knowledge",
            'professionals_button_label' => 'Join PSB',
            'professionals_action' => 'member.register',
            'organizations_label' => 'For employers',
            'organizations_heading' => 'Shape the future',
            'organizations_points' => "Support your team\nPartner with PSB",
            'organizations_button_label' => 'Get in touch',
            'organizations_action' => 'contact.section',
            'is_visible' => 0,
        ])
        ->assertRedirect(route('homepage-sections.index'));

    $section = HomepageAudienceSection::query()->firstOrFail();

    expect($section->sectors)->toBe(['Banking', 'Technology', 'Manufacturing'])
        ->and($section->professionals_points)->toBe(['Meet peers', 'Share knowledge'])
        ->and($section->organizations_points)->toBe(['Support your team', 'Partner with PSB'])
        ->and($section->is_visible)->toBeFalse();
});

it('allows administrators to edit and hide the Bangladesh feature', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('homepage-sections.bangladesh.update'), [
            'heading_line_1' => 'People first.',
            'heading_line_2' => 'Progress together.',
            'image_alt' => 'A PSB gathering in Dhaka.',
            'image_position' => 'center top',
            'is_visible' => 0,
        ])
        ->assertRedirect(route('homepage-sections.index'));

    $feature = HomepageBangladeshFeature::query()->firstOrFail();

    expect($feature->heading_line_1)->toBe('People first.')
        ->and($feature->heading_line_2)->toBe('Progress together.')
        ->and($feature->image_position)->toBe('center top')
        ->and($feature->is_visible)->toBeFalse();
});

it('rejects empty industry lists and destinations outside the admin choices', function () {
    $this->actingAs(User::factory()->create());

    $data = [
        'eyebrow' => 'Membership',
        'heading' => 'One network.',
        'highlight' => 'Every industry.',
        'description' => 'A PSB community.',
        'sector_label' => 'From',
        'sector_note' => 'Across Bangladesh.',
        'sectors' => " \n ",
        'professionals_label' => 'For HR professionals',
        'professionals_heading' => 'Grow together',
        'professionals_points' => 'Connect',
        'professionals_button_label' => 'Join',
        'professionals_action' => 'member.register',
        'organizations_label' => 'For organizations',
        'organizations_heading' => 'Lead together',
        'organizations_points' => 'Partner',
        'organizations_button_label' => 'Contact',
        'organizations_action' => 'contact.section',
        'is_visible' => 1,
    ];

    $this->put(route('homepage-sections.audience.update'), $data)
        ->assertSessionHasErrors(['sectors']);

    $data['sectors'] = 'Banking';
    $data['professionals_action'] = 'https://example.test';
    $this->from(route('homepage-sections.index'))
        ->put(route('homepage-sections.audience.update'), $data)
        ->assertSessionHasErrors(['professionals_action']);

    expect(HomepageAudienceSection::query()->count())->toBe(0);
});
