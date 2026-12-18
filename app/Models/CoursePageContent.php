<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CoursePageContent extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'highlight',
        'description',
        'button_label',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => 'Learning at PSB',
            'heading' => 'Make room for',
            'highlight' => 'what comes next.',
            'description' => 'Practical training and shared expertise to help professionals grow, lead, and make a lasting impact.',
            'button_label' => 'Become a member',
        ];
    }
}
