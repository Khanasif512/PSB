<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    if (!Schema::hasTable('galleries')) {
        Schema::create('galleries', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->longText('description')->nullable();
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }
});

it('renders gallery photos with accessible lightbox links', function () {
    DB::table('galleries')->insert([
        'title' => 'PSB Annual Gathering',
        'description' => 'Ideas and connections from the PSB community.',
        'image' => 'annual-gathering.jpg',
        'created_at' => now(),
        'updated_at' => now(),
    ]);

    $this->get(route('gallery.galleryview'))
        ->assertOk()
        ->assertSee('GALLERY')
        ->assertSee('A community in')
        ->assertSee('PSB Annual Gathering')
        ->assertSee('Ideas and connections from the PSB community.')
        ->assertSee('data-gallery="psb-community-gallery"', false)
        ->assertSee(asset('Backend/images/galleryimage/annual-gathering.jpg'), false)
        ->assertSee('gallery.css', false)
        ->assertDontSee('DataTable');
});

it('shows a welcoming empty state when no gallery photos exist', function () {
    $this->get(route('gallery.galleryview'))
        ->assertOk()
        ->assertSee('The archive is growing')
        ->assertSee('Our next moment is just around the corner.')
        ->assertSee('0')
        ->assertDontSee('DataTable');
});
