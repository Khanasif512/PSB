<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageMemberSection extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'highlight',
        'description',
        'button_label',
        'display_count',
        'is_visible',
    ];

    protected $casts = [
        'display_count' => 'integer',
        'is_visible' => 'boolean',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => 'Our members',
            'heading' => 'People who move us',
            'highlight' => 'forward',
            'description' => 'Meet the professionals connecting ideas and shaping progress across Bangladesh.',
            'button_label' => 'All members',
            'display_count' => 6,
            'is_visible' => true,
        ];
    }
}
