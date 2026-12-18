<?php

namespace App\Models\Backend;

use Illuminate\Database\Eloquent\Model;

class About extends Model
{
    protected $casts = [
        'page_content' => 'array',
    ];

    public static function pageContentDefaults(): array
    {
        return [
            'hero' => [
                'title' => 'About',
                'eyebrow' => 'Professionals. Purpose. Progress.',
                'intro' => 'A community for professionals across Bangladesh to connect, exchange ideas, and advance professional practice.',
                'cta_label' => 'Discover our purpose',
                'index_label' => 'About the society',
            ],
            'purpose' => [
                'eyebrow' => 'Why we come together',
                'heading' => 'Professional growth starts',
                'highlight' => 'shared knowledge.',
                'aside' => 'A shared space for ideas, experience, and possibility.',
            ],
            'audience' => [
                'eyebrow' => 'A community for people',
                'heading' => 'Different paths.',
                'highlight' => 'One shared purpose.',
                'aside' => 'There is room here for every perspective that helps professionals and institutions move forward.',
                'cards' => [
                    [
                        'title' => 'Experienced professionals',
                        'description' => 'Share hard-won insight, compare approaches, and help shape the standards of professional practice.',
                    ],
                    [
                        'title' => 'Emerging talent',
                        'description' => 'Build confidence, broaden your perspective, and learn alongside people who have already made the journey.',
                    ],
                    [
                        'title' => 'Organizations & changemakers',
                        'description' => 'Connect with people working across sectors to strengthen teams, systems, and opportunities.',
                    ],
                ],
            ],
            'journey' => [
                'eyebrow' => 'Where we focus',
                'heading' => 'Practical support.',
                'highlight' => 'Lasting progress.',
                'intro' => 'PSB brings professional learning, shared expertise, and practical support together to strengthen people and organizations.',
                'items' => [
                    [
                        'label' => 'Build capability',
                        'title' => 'Professional development',
                        'description' => 'Support growth through training, workshops, mentoring, and opportunities to learn from peers.',
                    ],
                    [
                        'label' => 'Inform better practice',
                        'title' => 'Research & policy',
                        'description' => 'Encourage informed discussion, research, and recommendations that help shape professional systems.',
                    ],
                    [
                        'label' => 'Stand alongside members',
                        'title' => 'Member & organization support',
                        'description' => 'Connect members and organizations with guidance, collaboration, and services that help them move forward.',
                    ],
                ],
            ],
            'pillars' => [
                'eyebrow' => 'What guides us',
                'heading' => 'Professionalism',
                'highlight' => 'with purpose.',
                'intro' => 'We aim to make every connection, learning opportunity, and contribution count for the people and institutions we serve.',
                'items' => [
                    [
                        'title' => 'Integrity',
                        'description' => 'Act with care, fairness, and respect for the trust placed in our professional community.',
                    ],
                    [
                        'title' => 'Excellence',
                        'description' => 'Keep learning, raise the standard of our practice, and share what works with others.',
                    ],
                    [
                        'title' => 'Service',
                        'description' => 'Use our skills and connections to contribute to the progress of members and society.',
                    ],
                ],
            ],
            'place' => [
                'art_label' => 'Bangladesh',
                'eyebrow' => 'Rooted here, open to everyone',
                'heading' => 'Rooted in Bangladesh.',
                'highlight' => 'Open to possibility.',
                'intro' => 'From local experience to shared ambition, our community welcomes professionals and organizations working toward a stronger future.',
                'location_label' => 'Find us',
                'linkedin_label' => 'Find us on LinkedIn',
            ],
            'join' => [
                'eyebrow' => 'Your experience can make a difference',
                'heading' => "Let's move",
                'highlight' => 'professionalism forward.',
                'intro' => 'Bring your experience, an idea, or a willingness to contribute. Professional progress is stronger when we work together.',
                'button_label' => 'Get involved',
                'events_label' => 'Explore upcoming events',
            ],
        ];
    }
}