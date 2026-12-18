<?php

use App\Models\Course;
use App\Models\CoursePageContent;
use App\Models\RegistrationPageContent;
use App\Models\User;

it('allows administrators to edit training page copy and publish training records', function () {
    $this->actingAs(User::factory()->create());

    $this->put(route('course.page-content.update'), [
        'eyebrow' => 'Learning for leaders',
        'heading' => 'Build better teams',
        'highlight' => 'together.',
        'description' => 'Workshops and resources for thoughtful leadership.',
        'button_label' => 'Join our network',
    ])->assertRedirect(route('course.index'));

    $this->post(route('course.store'), [
        'title' => 'People leadership essentials',
        'description' => '<p>Build <strong>stronger teams</strong> with practical tools.</p>',
        'start' => '2026-12-20',
        'end' => '2026-12-21',
    ])->assertRedirect();

    $course = Course::query()->firstOrFail();
    expect(CoursePageContent::query()->firstOrFail()->heading)->toBe('Build better teams')
        ->and($course->start)->toBe('2026-12-20')
        ->and($course->end)->toBe('2026-12-21');

    $this->get(route('course.view'))
        ->assertOk()
        ->assertSee('Build better teams')
        ->assertSee('together.')
        ->assertSee('People leadership essentials')
        ->assertSee('Build stronger teams with practical tools.')
        ->assertDontSee('<strong>stronger teams</strong>', false);
});

it('allows administrators to edit registration page copy without changing member form fields', function () {
    $this->actingAs(User::factory()->create())
        ->put(route('member.registration-page.update'), [
            'eyebrow' => 'Join PSB',
            'heading' => 'Bring your perspective',
            'highlight' => 'to the table.',
            'description' => 'Create a profile and connect with professionals around Bangladesh.',
            'form_heading' => 'Your membership details',
            'submit_label' => 'Create my account',
            'privacy_note' => 'We use your details to manage your membership.',
        ])
        ->assertRedirect(route('member.index'));

    expect(RegistrationPageContent::query()->firstOrFail()->submit_label)->toBe('Create my account');

    $this->get(route('member.index'))
        ->assertOk()
        ->assertSee('Public registration page')
        ->assertSee(route('member.registration-page.update'), false);

    $this->get(route('member.register'))
        ->assertOk()
        ->assertSee('Bring your perspective')
        ->assertSee('to the table.')
        ->assertSee('Your membership details')
        ->assertSee('Create my account')
        ->assertSee('name="name"', false)
        ->assertSee('name="organization"', false)
        ->assertSee('name="batch_group"', false)
        ->assertSee('name="blood_group"', false)
        ->assertSee('name="login_email"', false)
        ->assertSee(route('member.store'), false);
});

it('renders a working edit form for an existing training record', function () {
    $course = new Course();
    $course->title = 'Coaching in the workplace';
    $course->description = 'A practical workshop.';
    $course->file = null;
    $course->save();

    $this->actingAs(User::factory()->create())
        ->get(route('course.edit', $course))
        ->assertOk()
        ->assertSee('Public training page')
        ->assertSee('Training Update')
        ->assertSee('Coaching in the workplace')
        ->assertSee(route('course.update', $course), false);
});
