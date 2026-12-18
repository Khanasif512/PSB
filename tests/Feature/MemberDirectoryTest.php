<?php

use Illuminate\Support\Facades\DB;

function createDirectoryMember(array $attributes = []): int
{
    return DB::table('members')->insertGetId(array_merge([
        'name' => 'Ayesha Rahman',
        'organization' => 'Northstar Finance',
        'position' => 'People Operations Lead',
        'area' => 'Dhaka',
        'batch_group' => '25th',
        'blood_group' => 'A+',
        'login_email' => 'ayesha@example.test',
        'password' => bcrypt('password'),
        'created_at' => now(),
        'updated_at' => now(),
    ], $attributes));
}

it('serves the members page at the public reference path with searchable profiles', function () {
    $memberId = createDirectoryMember();
    createDirectoryMember([
        'name' => 'Rafi Hasan',
        'organization' => 'Brightline Manufacturing',
        'position' => 'Operations Manager',
        'area' => 'Chattogram',
        'login_email' => 'rafi@example.test',
    ]);

    $this->get('/members')
        ->assertOk()
        ->assertSee('MEMBERS')
        ->assertSee('One network.')
        ->assertSee('Two ways')
        ->assertSee(asset('Frontend/assets/img/logo.webp'), false)
        ->assertSee('Ayesha Rahman')
        ->assertSee('Rafi Hasan')
        ->assertSee(route('member.details', $memberId), false);

    $this->get(route('member.show', ['q' => 'Ayesha', 'area' => 'Dhaka']))
        ->assertOk()
        ->assertSee('Ayesha Rahman')
        ->assertDontSee('Rafi Hasan')
        ->assertSee('Showing');
});

it('keeps member profile routes working and redirects the old directory URL', function () {
    $memberId = createDirectoryMember();

    $this->get('/member/details')
        ->assertRedirect(route('member.show'), 301);

    $this->get(route('member.details', $memberId))
        ->assertOk()
        ->assertSee('Ayesha Rahman')
        ->assertSee(asset('Frontend/assets/img/logo.webp'), false)
        ->assertSee('Professional profile')
        ->assertDontSee('Visiting card');

    $this->get(route('member.details', 999999))
        ->assertNotFound();

    expect(route('member.index'))->toContain('/admin/members');
});
