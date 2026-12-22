<?php
/** What We Do page (what-we-do.php): sections, fields and original text. */

$pillar = fn(string $label, string $anchor, string $title, string $text, array $services, string $kicker, string $fallback) => [
    'label' => $label, 'anchor' => $anchor, 'version' => 1,
    'help'  => 'One of the three service blocks, with its picture.',
    'fields' => [
        'kicker'   => ['type' => 'text', 'label' => 'Number or small label', 'default' => $kicker],
        'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => $title],
        'text'     => ['type' => 'textarea', 'label' => 'Short text (optional)', 'rows' => 3, 'default' => $text],
        'services' => ['type' => 'list', 'label' => 'Services', 'default' => $services],
        'image'    => ['type' => 'image', 'label' => 'Picture', 'default' => '', 'fallback' => $fallback,
                       'help' => 'A landscape picture (about 4:3) works best. Until you upload one, a built-in illustration is shown.'],
        'image_alt' => ['type' => 'text', 'label' => 'Picture description (for screen readers and Google)', 'default' => $title],
    ],
];

return [
    'intro' => [
        'label' => 'Intro', 'anchor' => '', 'version' => 1,
        'help'  => 'The heading at the top of the page.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'What We Do'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'What we do depends on'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => "what's stopping you from growing."],
            'text'     => ['type' => 'textarea', 'label' => 'Text', 'rows' => 3, 'default' => 'The right marketing expertise to help your business attract more customers and achieve better returns.'],
            'steps'    => ['type' => 'list', 'label' => 'Quick links under the heading', 'max' => 3, 'default' => ['Get found.', 'Get chosen.', 'Grow.'],
                           'help' => 'One per line. They jump to the three service blocks.'],
        ],
    ],
    'found' => $pillar('Get found', 'get-found', 'Get found.', '',
        ['AI Search Visibility', 'SEO & Local Search', 'Google Ads'], '01', 'assets/what-we-do/get-found.svg'),
    'chosen' => $pillar('Get chosen', 'get-chosen', 'Get chosen.', '',
        ['Meta Ads', 'Creative & Content', 'Retargeting'], '02', 'assets/what-we-do/get-chosen.svg'),
    'grow' => $pillar('Grow', 'grow', 'Grow.', '',
        ['Conversion Optimisation', 'Performance Tracking', 'Campaign Optimisation'], '03', 'assets/what-we-do/grow.svg'),
    'connected' => [
        'label' => 'Strategy line', 'anchor' => '', 'version' => 1,
        'help'  => 'The dark line that ties the three blocks together.',
        'fields' => [
            'title'    => ['type' => 'text', 'label' => 'Line', 'default' => 'Connected by strategy.'],
            'title_hl' => ['type' => 'text', 'label' => 'Line (orange part)', 'default' => 'Measured by performance.'],
        ],
    ],
    'partner' => [
        'label' => 'Partner', 'anchor' => 'partner', 'version' => 1,
        'help'  => 'The Creative Elements partnership.',
        'fields' => [
            'label'        => ['type' => 'text', 'label' => 'Small label', 'default' => 'Our creative & SEO partner'],
            'title'        => ['type' => 'text', 'label' => 'Heading', 'default' => 'The right expertise.'],
            'title_hl'     => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'Working together.'],
            'partner_name' => ['type' => 'text', 'label' => 'Partner name', 'default' => 'Creative Elements'],
            'text'         => ['type' => 'textarea', 'label' => 'Text', 'rows' => 3, 'default' => 'We partner with Creative Elements to combine digital advertising and growth strategy with specialist creative and SEO expertise.'],
            'cards'        => ['type' => 'repeater', 'label' => 'Who does what', 'item' => 'Card', 'max' => 3, 'fields' => [
                'name' => ['type' => 'text', 'label' => 'Name'],
                'text' => ['type' => 'text', 'label' => 'What they do'],
            ], 'default' => [
                ['name' => 'Hans Digital', 'text' => 'Paid advertising, AI visibility, strategy and performance tracking.'],
                ['name' => 'Creative Elements', 'text' => 'Creative, content and SEO.'],
            ]],
            'result'       => ['type' => 'text', 'label' => 'Line under the cards', 'default' => 'One coordinated strategy for your business.'],
        ],
    ],
    'cta' => [
        'label' => 'Call to action', 'anchor' => '', 'version' => 1,
        'help'  => 'The closing line and the orange box at the bottom of the page.',
        'fields' => [
            'lead'      => ['type' => 'text', 'label' => 'Closing line above the box', 'default' => "You don't need everything."],
            'lead_hl'   => ['type' => 'text', 'label' => 'Closing line (orange part)', 'default' => 'You need what works for your business.'],
            'title'     => ['type' => 'text', 'label' => 'Heading', 'default' => "Let's find your next opportunity for growth."],
            'button'    => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
            'note'      => ['type' => 'text', 'label' => 'Small line under the button', 'default' => 'No commitment. No obligation. Just practical advice.'],
            'call_text' => ['type' => 'text', 'label' => 'Book a Call line', 'default' => 'Prefer a conversation?'],
            'call_link' => ['type' => 'text', 'label' => 'Book a Call link text', 'default' => 'Book a Call.'],
        ],
    ],
];
