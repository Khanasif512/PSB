<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageBangladeshFeature extends Model
{
    protected $fillable = [
        'heading_line_1',
        'heading_line_2',
        'image_path',
        'image_alt',
        'image_position',
        'is_visible',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'heading_line_1' => 'Built in Bangladesh.',
            'heading_line_2' => 'For every workplace.',
            'image_path' => null,
            'image_alt' => 'PSB professionals at a community event.',
            'image_position' => 'center 42%',
            'is_visible' => true,
        ];
    }
}
