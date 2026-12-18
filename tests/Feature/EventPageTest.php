<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use App\Models\EventPageContent;
use App\Models\User;

beforeEach(function () {
    if (!Schema::hasTable('events')) {
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('type')->nullable();
            $table->string('slug')->nullable();
            $table->date('published_date')->nullable();
            $table->dateTime('start_time')->nullable();
            $table->dateTime('end_time')->nullable();
            $table->string('image')->nullable();
            $table->string('file')->nullable();
            $table->longText('description')->nullable();
            $table->boolean('is_active')->default(false);
            $table->timestamps();
        });
    }
});

it('renders the events landing page and routes legacy events without slugs by id', function () {
    $eventId = DB::table('events')->insertGetId([
        'title' => 'PSB Annual Gathering',
        'published_date' => '2026-03-15',
        'description' => '<p>Ideas and connections from the PSB community.</p>',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('event.view'))
        ->assertOk()
        ->assertSee('EVENTS')
        ->assertSee('Different rooms,')
        ->assertSee('Every gathering')
        ->assertSee('PSB Annual Gathering')
        ->assertSee(route('event.details', $eventId), false);

    $this->get(route('event.details', $eventId))
        ->assertOk()
        ->assertSee('PSB Annual Gathering')
        ->assertSee('Ideas and connections from the PSB community.');
});

it('features an event with a future start time and returns 404 for unknown event routes', function () {
    $eventId = DB::table('events')->insertGetId([
        'title' => 'PSB Futures Forum',
        'slug' => 'psb-futures-forum',
        'published_date' => now()->toDateString(),
        'start_time' => now()->addWeek(),
        'description' => 'A forward-looking conversation.',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('event.view'))
        ->assertOk()
        ->assertSee('PSB Futures Forum')
        ->assertSee(route('event.details', 'psb-futures-forum'), false);

    $this->get(route('event.details', 'missing-event'))
        ->assertNotFound();

    expect(DB::table('events')->where('id', $eventId)->exists())->toBeTrue();
});

it('lets administrators edit event page copy and publish scheduled events', function () {
    $content = EventPageContent::defaultContent();
    $content['hero']['intro'] = 'Gather, learn, and move forward together.';
    $content['formats']['items'][0]['title'] = 'Conversations that move us.';
    $content['join']['member_label'] = 'Become part of PSB';

    $this->actingAs(User::factory()->create());

    $this->get(route('event.index'))
        ->assertOk()
        ->assertSee('Public event page content')
        ->assertSee('name="content[formats][items][0][title]"', false);

    $this->put(route('event.page-content.update'), ['content' => $content])
        ->assertRedirect(route('event.index'));

    expect(EventPageContent::query()->firstOrFail()->content['formats']['items'][0]['title'])
        ->toBe('Conversations that move us.');

    $start = now()->addWeek();
    $end = $start->copy()->addHours(2);
    $eventData = [
        'title' => 'PSB Annual Conference',
        'type' => 'Forum',
        'published_date' => now()->toDateString(),
        'start_time' => $start->format('Y-m-d\TH:i'),
        'end_time' => $end->format('Y-m-d\TH:i'),
        'description' => '<p>Ideas and connections from the PSB community.</p>',
    ];

    $this->from(route('event.index'))
        ->post(route('event.store'), array_merge($eventData, [
            'end_time' => $start->copy()->subHour()->format('Y-m-d\TH:i'),
        ]))
        ->assertSessionHasErrors(['end_time']);

    $this->post(route('event.store'), $eventData)->assertRedirect();

    $event = \App\Models\Event::query()->firstOrFail();
    expect($event->type)->toBe('Forum')
        ->and(\Illuminate\Support\Carbon::parse($event->start_time)->isFuture())->toBeTrue();

    $this->get(route('event.edit', $event->id))
        ->assertOk()
        ->assertSee('Public event page content')
        ->assertSee('event-start-time', false)
        ->assertSee('PSB Annual Conference');

    $this->get(route('event.view'))
        ->assertOk()
        ->assertSee('Gather, learn, and move forward together.')
        ->assertSee('Conversations that move us.')
        ->assertSee('PSB Annual Conference')
        ->assertSee('Become part of PSB')
        ->assertSee('Join the')
        ->assertSee('exchange.');
});
