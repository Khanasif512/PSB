<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class HomepageHeroSection extends Model
{
    protected $fillable = [
        'eyebrow',
        'heading_line_1',
        'heading_line_2',
        'description',
        'full_description',
        'details_label',
        'read_more_label',
        'read_more_route',
        'primary_button_label',
        'member_button_label',
        'primary_route',
        'member_route',
        'secondary_button_label',
        'secondary_route',
        'visual_label',
        'visual_logo_path',
        'slide_interval',
        'is_visible',
        'show_eyebrow',
        'show_description',
        'show_full_description',
        'show_read_more',
        'show_primary_action',
        'show_secondary_action',
        'show_visual',
        'show_site_logo',
    ];

    protected $casts = [
        'is_visible' => 'boolean',
        'show_eyebrow' => 'boolean',
        'show_description' => 'boolean',
        'show_full_description' => 'boolean',
        'show_read_more' => 'boolean',
        'show_primary_action' => 'boolean',
        'show_secondary_action' => 'boolean',
        'show_visual' => 'boolean',
        'show_site_logo' => 'boolean',
        'slide_interval' => 'integer',
    ];

    public static function defaultAttributes(?string $aboutDescription = null): array
    {
        $aboutDescription = trim(strip_tags((string) $aboutDescription));

        return [
            'eyebrow' => 'Professionals Society of Bangladesh',
            'heading_line_1' => 'Connecting professionals.',
            'heading_line_2' => 'Advancing Bangladesh.',
            'description' => $aboutDescription !== ''
                ? Str::words($aboutDescription, 40, '...')
                : 'A platform for professionals across Bangladesh to connect, collaborate, and move our community forward.',
            'full_description' => $aboutDescription !== ''
                ? Str::words($aboutDescription, 150, '...')
                : 'Professionals Society of Bangladesh brings people together to exchange ideas, build relationships, and strengthen the professional community.',
            'details_label' => 'Read the full introduction',
            'read_more_label' => 'See more about us',
            'read_more_route' => 'about.details',
            'primary_button_label' => 'Join the network',
            'member_button_label' => 'Member area',
            'primary_route' => 'member.register',
            'member_route' => 'member.show',
            'secondary_button_label' => 'Upcoming events',
            'secondary_route' => 'event.view',
            'visual_label' => 'Professionals Society of Bangladesh',
            'visual_logo_path' => null,
            'slide_interval' => 6,
            'is_visible' => true,
            'show_eyebrow' => true,
            'show_description' => true,
            'show_full_description' => true,
            'show_read_more' => true,
            'show_primary_action' => true,
            'show_secondary_action' => true,
            'show_visual' => true,
            'show_site_logo' => true,
        ];
    }
}
