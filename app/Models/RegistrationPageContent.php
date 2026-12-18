<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class RegistrationPageContent extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'highlight',
        'description',
        'form_heading',
        'submit_label',
        'privacy_note',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => 'Join the PSB community',
            'heading' => 'Your experience',
            'highlight' => 'belongs here.',
            'description' => 'Connect with professionals across Bangladesh, exchange ideas, and help move our community forward.',
            'form_heading' => 'Create your membership account',
            'submit_label' => 'Submit registration',
            'privacy_note' => 'Your information is used to set up and manage your PSB membership.',
        ];
    }
}
