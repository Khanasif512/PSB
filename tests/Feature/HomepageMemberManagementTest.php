<?php

use App\Models\HomepageMemberSection;
use App\Models\Member;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

it('shows only homepage-enabled members in the configured section', function () {
    HomepageMemberSection::query()->create(array_merge(
        HomepageMemberSection::defaultAttributes(),
        ['heading' => 'Meet the professionals', 'display_count' => 1]
    ));

    $featuredMember = new Member();
    $featuredMember->name = 'Featured Professional';
    $featuredMember->login_email = 'featured@example.test';
    $featuredMember->password = Hash::make('password123');
    $featuredMember->is_homepage_visible = true;
    $featuredMember->homepage_order = 0;
    $featuredMember->save();

    $hiddenMember = new Member();
    $hiddenMember->name = 'Hidden Professional';
    $hiddenMember->login_email = 'hidden@example.test';
    $hiddenMember->password = Hash::make('password123');
    $hiddenMember->is_homepage_visible = false;
    $hiddenMember->homepage_order = 0;
    $hiddenMember->save();

    $this->get('/')
        ->assertOk()
        ->assertSee('Meet the professionals')
        ->assertSee('Featured Professional')
        ->assertDontSee('Hidden Professional');
});

it('allows administrators to create and edit homepage member profiles', function () {
    $this->actingAs(User::factory()->create())
        ->post(route('member.admin.store'), [
            'name' => 'New Professional',
            'login_email' => 'new-professional@example.test',
            'password' => 'password123',
            'homepage_order' => 2,
            'is_homepage_visible' => 1,
        ])
        ->assertRedirect(route('member.index'));

    $member = Member::where('login_email', 'new-professional@example.test')->firstOrFail();
    expect(Hash::check('password123', $member->password))->toBeTrue();

    $this->put(route('member.update', $member->id), [
        'name' => 'Updated Professional',
        'login_email' => 'new-professional@example.test',
        'password' => '',
        'homepage_order' => 1,
        'is_homepage_visible' => 0,
    ])->assertRedirect(route('member.index'));

    $member->refresh();
    expect($member->name)->toBe('Updated Professional')
        ->and($member->is_homepage_visible)->toBeFalse()
        ->and(Hash::check('password123', $member->password))->toBeTrue();
});

it('allows administrators to control the member section copy and visibility', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('member.section.update'), [
            'eyebrow' => 'Our community',
            'heading' => 'People shaping progress',
            'highlight' => 'together',
            'description' => 'A network of professionals across Bangladesh.',
            'button_label' => 'Explore members',
            'display_count' => 8,
            'is_visible' => 0,
        ])
        ->assertRedirect(route('member.index'));

    $this->assertDatabaseHas('homepage_member_sections', [
        'eyebrow' => 'Our community',
        'heading' => 'People shaping progress',
        'highlight' => 'together',
        'display_count' => 8,
        'is_visible' => 0,
    ]);
});
