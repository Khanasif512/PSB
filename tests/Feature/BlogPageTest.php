<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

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

it('features the latest community story and lists older stories by topic', function () {
    DB::table('events')->insert([
        [
            'title' => 'PSB Learning Forum',
            'type' => 'Learning',
            'slug' => 'psb-learning-forum',
            'published_date' => '2026-03-15',
            'description' => '<p>Practical ideas for stronger professional communities.</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
        [
            'title' => 'PSB Leadership Exchange',
            'type' => 'Leadership',
            'slug' => 'psb-leadership-exchange',
            'published_date' => '2026-04-20',
            'description' => '<p>Leaders sharing experience and new perspectives.</p>',
            'created_at' => now(),
            'updated_at' => now(),
        ],
    ]);

    $this->get(route('blog.view'))
        ->assertOk()
        ->assertSee('BLOG')
        ->assertSee('PSB Leadership Exchange')
        ->assertSee('PSB Learning Forum')
        ->assertSee('data-blog-category="learning"', false)
        ->assertSee('data-blog-filter="learning"', false)
        ->assertSee(route('event.details', 'psb-learning-forum'), false);
});
