<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HomepageAudienceSection extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading',
        'highlight',
        'description',
        'sector_label',
        'sector_note',
        'sectors',
        'professionals_label',
        'professionals_heading',
        'professionals_points',
        'professionals_button_label',
        'professionals_action',
        'organizations_label',
        'organizations_heading',
        'organizations_points',
        'organizations_button_label',
        'organizations_action',
        'is_visible',
    ];

    protected $casts = [
        'sectors' => 'array',
        'professionals_points' => 'array',
        'organizations_points' => 'array',
        'is_visible' => 'boolean',
    ];

    public static function defaultAttributes(): array
    {
        return [
            'eyebrow' => 'Membership',
            'heading' => 'One network.',
            'highlight' => 'Every industry.',
            'description' => 'PSB brings people professionals and organizations together to exchange ideas, build relationships and move workplace practice forward across Bangladesh.',
            'sector_label' => 'HR leaders from',
            'sector_note' => '…and a growing community across Bangladesh’s economy.',
            'sectors' => [
                'Banking & finance',
                'Insurance',
                'Conglomerates',
                'Manufacturing',
                'Automotive',
                'Technology',
                'FMCG & food',
                'Hospitality',
            ],
            'professionals_label' => 'For HR professionals',
            'professionals_heading' => 'Grow with your peers',
            'professionals_points' => [
                'Connect with HR peers across industries',
                'Join PSB events and knowledge-sharing sessions',
                'Trade practical ideas for people challenges',
                'Build your practice with a trusted community',
            ],
            'professionals_button_label' => 'Become a member',
            'professionals_action' => 'member.register',
            'organizations_label' => 'For organizations',
            'organizations_heading' => 'Lead the conversation',
            'organizations_points' => [
                'Connect your HR team with professionals nationwide',
                'Explore event and knowledge-sharing partnerships',
                'Share the people practices that work for you',
                'Help shape better workplaces in Bangladesh',
            ],
            'organizations_button_label' => 'Talk with PSB',
            'organizations_action' => 'contact.section',
            'is_visible' => true,
        ];
    }
}
