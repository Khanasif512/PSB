<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventPageContent extends Model
{
    protected $fillable = ['content'];

    protected $casts = [
        'content' => 'array',
    ];

    public static function defaultContent(): array
    {
        return [
            'hero' => [
                'eyebrow' => 'People, ideas & possibility',
                'title' => 'EVENTS',
                'intro' => 'From professional forums to conversations over coffee, every PSB gathering is a chance to share ideas and move forward together.',
                'archive_link' => 'Explore the archive',
                'visual_caption' => 'A place for every profession',
                'footer_left' => 'Professionals. Purpose. Progress.',
                'footer_right' => 'Dhaka, Bangladesh',
            ],
            'next' => [
                'label' => 'Next on the calendar',
                'details_label' => 'Event details',
                'media_caption' => 'A new room to exchange ideas',
                'tba_label' => 'TBA',
                'empty_heading' => 'The next gathering is in the works.',
                'empty_intro' => 'Dates and details are shared as soon as they’re ready. Follow PSB or join the network to hear what’s next.',
                'linkedin_label' => 'Follow PSB on LinkedIn',
                'member_label' => 'Join the network',
            ],
            'formats' => [
                'eyebrow' => 'Formats',
                'heading' => 'Different rooms,',
                'highlight' => 'one exchange.',
                'intro' => 'Every format makes space for conversation, useful ideas and new connections.',
                'items' => [
                    [
                        'meta' => 'Conferences & forums',
                        'title' => 'Big ideas, shared.',
                        'description' => 'Meet peers, hear fresh perspectives and explore the questions shaping professional life in Bangladesh.',
                    ],
                    [
                        'meta' => 'Knowledge sessions',
                        'title' => 'Learn by exchange.',
                        'description' => 'Focused sessions bring practical experience and useful knowledge into the same conversation.',
                    ],
                    [
                        'meta' => 'Community gatherings',
                        'title' => 'Connections that last.',
                        'description' => 'Build relationships across disciplines and keep the conversation going beyond the room.',
                    ],
                ],
            ],
            'archive' => [
                'eyebrow' => 'Archive',
                'heading' => 'Every gathering',
                'highlight' => 'so far.',
                'count_singular' => 'gathering',
                'count_plural' => 'gatherings',
                'count_suffix' => 'from the PSB community.',
                'date_unknown' => 'Date to be announced',
                'empty_heading' => 'Our story is just getting started.',
                'empty_intro' => 'Past gatherings will appear here. In the meantime, connect with the PSB community.',
                'empty_link_label' => 'Join the network',
            ],
            'join' => [
                'eyebrow' => 'Membership',
                'heading' => 'Join the',
                'highlight' => 'exchange.',
                'intro' => 'Bring your experience, an idea, or a willingness to contribute. Professional progress is stronger when we work together.',
                'linkedin_label' => 'Follow PSB on LinkedIn',
                'member_label' => 'Join the network',
            ],
            'detail' => [
                'default_type' => 'PSB gathering',
                'published_prefix' => 'Published',
                'all_events_label' => 'All events',
                'back_label' => 'Back to all events',
                'stay_connected_eyebrow' => 'Stay connected',
                'stay_connected_heading' => 'Keep the conversation going.',
                'stay_connected_intro' => 'Join professionals across Bangladesh and be part of the next PSB gathering.',
                'join_label' => 'Join the network',
                'description_fallback' => 'More details about this gathering will be shared soon.',
            ],
        ];
    }
}
