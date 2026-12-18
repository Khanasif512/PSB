<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class Home extends Model
{
    //

    protected $fillable = [
        'title',
        'description',
        'image',
        'cv',
        'hero_visible',
        'hero_order',
        'hero_position',

    ];

    protected $casts = [
        'hero_visible' => 'boolean',
        'hero_order' => 'integer',
    ];
}
