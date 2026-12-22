<?php
/**
 * Home page: editable sections, in page order.
 * Edited in Admin > Pages > Home. 'default' is the website text.
 *
 * 'version': when a section's default text is rewritten, raise its version.
 * Edits saved under an older version are then ignored, so the new text shows.
 */
return [

    'hero' => [
        'label' => 'Hero', 'anchor' => '', 'photo' => true, 'version' => 2,
        'help'  => 'The first thing visitors see: headline, your name, photo, credentials and buttons.',
        'fields' => [
            'badge'      => ['type' => 'text', 'label' => 'Small badge at the top', 'default' => 'Brisbane, Australia'],
            'title'      => ['type' => 'text', 'label' => 'Headline (first part)', 'default' => 'Big brand thinking.'],
            'title_hl'   => ['type' => 'text', 'label' => 'Headline (orange part)', 'default' => 'Small business growth.'],
            'name'       => ['type' => 'text', 'label' => 'Your name', 'default' => 'Hans Wickramasinghe'],
            'subtitle'   => ['type' => 'text', 'label' => 'Line under your name', 'default' => 'CEO & Chief Strategist, Hans Digital'],
            'creds'      => ['type' => 'repeater', 'label' => 'Credentials (left of the photo)', 'item' => 'Credential', 'max' => 4, 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Big text'],
                'text'  => ['type' => 'textarea', 'label' => 'Small text', 'rows' => 2],
            ], 'default' => [
                ['title' => '17 years', 'text' => 'Advertising and marketing experience'],
                ['title' => 'Ogilvy', 'text' => 'Former Key Account Director'],
                ['title' => 'Gold Winner', 'text' => "2019 Young Spikes, APAC,\nMedia Planning"],
            ]],
            'quote'      => ['type' => 'textarea', 'label' => 'Positioning (right of the photo)', 'default' => 'Helping businesses get found, get chosen and grow.', 'rows' => 2],
            'quote_sub'  => ['type' => 'textarea', 'label' => 'Text under the positioning', 'default' => 'Working with small businesses, tradies, startups, ecommerce brands, charities and sports clubs.', 'rows' => 3],
            'tags'       => ['type' => 'list', 'label' => 'Tags (right side)', 'default' => ['AI Visibility', 'Google Ads', 'Meta Ads', 'SEO', 'Strategy', 'Tracking'], 'max' => 12],
            'cta'        => ['type' => 'text', 'label' => 'Main button', 'default' => 'Get Your Free Performance Audit'],
            'cta2'       => ['type' => 'text', 'label' => 'Second button (Book a Call)', 'default' => 'Book a Call'],
            'micro'      => ['type' => 'text', 'label' => 'Small line under the buttons (optional)', 'default' => ''],
        ],
    ],

    'band1' => [
        'label' => 'Band 1', 'anchor' => '', 'version' => 2,
        'help'  => 'The dark scrolling strip under the hero.',
        'fields' => [
            'items' => ['type' => 'list', 'label' => 'Words', 'default' => ['AI Visibility', 'Google Ads', 'Meta Ads', 'SEO', 'Strategy', 'Creative', 'Conversion', 'Tracking', 'LinkedIn Ads', 'Brand'], 'max' => 20],
        ],
    ],

    'business' => [
        'label' => 'Your business', 'anchor' => '', 'version' => 2,
        'help'  => '"Is your digital marketing working for you?" and the list of problems.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Your business'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Is your digital marketing'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'working for you?'],
            'lead'     => ['type' => 'textarea', 'label' => 'Intro text', 'default' => "Running a business is demanding enough. Understanding whether your marketing is working shouldn't make it harder.", 'rows' => 3],
            'cta'      => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
            'problems' => ['type' => 'list', 'label' => 'Problems', 'default' => [
                'Spending money on ads but not getting enough customers?',
                'Getting enquiries that rarely turn into sales?',
                'Losing potential customers to your competitors?',
                'Wondering why your advertising costs keep increasing?',
                'Unsure which marketing activities are bringing in revenue?',
                'Struggling to get discovered on Google and AI search?',
            ], 'max' => 10],
            'note'        => ['type' => 'textarea', 'label' => 'Text under the problems', 'default' => "You're investing in marketing. You should be seeing a return.", 'rows' => 2],
            'note_strong' => ['type' => 'text', 'label' => 'Bold line under that', 'default' => "Let's fix that."],
        ],
    ],

    'results' => [
        'label' => 'Results', 'anchor' => 'results', 'version' => 2,
        'help'  => '"Here\'s what I\'ve fixed for other businesses." and the result cards.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Results'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => "Here's what I've fixed"],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'for other businesses.'],
            'intro'    => ['type' => 'textarea', 'label' => 'Intro text', 'default' => "A few examples of how I've helped businesses overcome their marketing challenges and achieve measurable results.", 'rows' => 3],
            'items'    => ['type' => 'repeater', 'label' => 'Result cards', 'item' => 'Result', 'max' => 12, 'fields' => [
                'industry' => ['type' => 'text', 'label' => 'Industry'],
                'result'   => ['type' => 'text', 'label' => 'Result (big text)'],
                'text'     => ['type' => 'textarea', 'label' => 'Description (optional)', 'rows' => 2],
            ], 'default' => [
                ['industry' => 'Glass & Glazing', 'result' => '2x → 8x return on ad spend', 'text' => 'Quadrupled the return on advertising spend.'],
                ['industry' => 'Pet Food Ecommerce', 'result' => '13x return on ad spend', 'text' => 'Generated $26,000 in revenue from $2,000 in advertising spend.'],
                ['industry' => 'Industrial Seating & Parts', 'result' => 'XXx return on ad spend', 'text' => ''],
                ['industry' => 'Restaurant', 'result' => '3x restaurant bookings', 'text' => 'Tripled bookings through Meta advertising.'],
                ['industry' => 'Caravan Business', 'result' => 'More enquiries, reliable lead tracking', 'text' => 'Improved enquiry tracking and increased lead volumes.'],
                ['industry' => 'Hospitality', 'result' => 'Day one customer acquisition', 'text' => 'Built an online presence and helped fill seats from opening day.'],
            ]],
            'closing'     => ['type' => 'text', 'label' => 'Closing line (bold)', 'default' => 'Your business could be next.'],
            'closing_sub' => ['type' => 'text', 'label' => 'Closing line (second)', 'default' => "Let's find out what's holding you back."],
            'cta'         => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
        ],
    ],

    'ai' => [
        'label' => 'AI visibility', 'anchor' => 'ai-visibility', 'version' => 2,
        'help'  => '"Will AI recommend yours?" with the example questions and what you assess.',
        'fields' => [
            'label'     => ['type' => 'text', 'label' => 'Small label', 'default' => 'AI search'],
            'title'     => ['type' => 'text', 'label' => 'Heading', 'default' => 'The way customers find businesses is changing.'],
            'title_hl'  => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'Will AI recommend yours?'],
            'ask_intro' => ['type' => 'text', 'label' => 'Line above the example questions', 'default' => 'Imagine your potential customers asking...'],
            'questions' => ['type' => 'list', 'label' => 'Example questions', 'default' => [
                'Who are the best electricians in Brisbane?',
                'Can you recommend a reliable accountant near me?',
                'Where should I book dinner on the Sunshine Coast?',
            ], 'max' => 6],
            'body'      => ['type' => 'textarea', 'label' => 'Text', 'help' => 'Leave an empty line between paragraphs.', 'rows' => 8, 'max' => 3000, 'default' =>
                "Customers are increasingly asking ChatGPT and Google's AI tools to help them decide which businesses to contact, visit or buy from.\n\n"
                . "They're not just searching for websites. They're asking for recommendations.\n\n"
                . 'The question is, how well positioned is your business to be discovered?'],
            'assess'    => ['type' => 'text', 'label' => 'Line above the checklist', 'default' => 'I assess how easily your business can be found, understood and verified online.'],
            'checks'    => ['type' => 'list', 'label' => 'Checklist', 'default' => [
                'AI search visibility', 'Google search presence', 'Website content',
                'Online reputation and reviews', 'Local business listings', 'Consistency of your business information',
            ], 'max' => 10],
            'note'      => ['type' => 'textarea', 'label' => 'Small print', 'default' => 'No one can guarantee that AI will recommend your business. But you can start improving the information these platforms may use to discover and understand it.', 'rows' => 3],
            'cta'       => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
        ],
    ],

    'approach' => [
        'label' => 'Approach', 'anchor' => 'approach', 'version' => 2,
        'help'  => '"Strategy before spend." and the five fundamentals (accordion).',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'My approach'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Strategy'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'before spend.'],
            'intro'    => ['type' => 'textarea', 'label' => 'Intro text', 'help' => 'Leave an empty line between paragraphs.', 'default' => "Spending more on advertising isn't always the answer.\n\nBefore recommending where to invest your marketing budget, I look at five fundamentals of your business.", 'rows' => 4],
            'items'    => ['type' => 'repeater', 'label' => 'Fundamentals', 'item' => 'Fundamental', 'max' => 8, 'fields' => [
                'title'    => ['type' => 'text', 'label' => 'Title'],
                'question' => ['type' => 'textarea', 'label' => 'Question', 'rows' => 2],
                'tags'     => ['type' => 'list', 'label' => 'Tags (optional, one per line)', 'max' => 6],
                'text'     => ['type' => 'textarea', 'label' => 'Extra text (optional)', 'rows' => 3],
            ], 'default' => [
                ['title' => 'Audience', 'question' => 'Are you reaching people who are likely to become customers?', 'tags' => [], 'text' => ''],
                ['title' => 'Offer', 'question' => 'Are you giving customers a compelling reason to choose your business?', 'tags' => [], 'text' => ''],
                ['title' => 'Creative', 'question' => 'Are your ads communicating what makes your business worth considering?', 'tags' => [], 'text' => ''],
                ['title' => 'Conversion', 'question' => 'Is it easy for potential customers to call, enquire, book or buy?', 'tags' => [], 'text' => ''],
                ['title' => 'Measurement', 'question' => 'Do you know which marketing activities are actually growing your business?', 'tags' => [], 'text' => ''],
            ]],
            'closing'  => ['type' => 'text', 'label' => 'Closing line', 'default' => 'Every advertising dollar should have a purpose.'],
            'cta'      => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
        ],
    ],

    'testimonials' => [
        'label' => 'Testimonials', 'anchor' => 'testimonials', 'version' => 2,
        'help'  => '"What my clients say."',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Testimonials'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'What my'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'clients say.'],
            'items'    => ['type' => 'repeater', 'label' => 'Testimonials', 'item' => 'Testimonial', 'max' => 12, 'fields' => [
                'quote'    => ['type' => 'textarea', 'label' => 'Quote', 'rows' => 3],
                'name'     => ['type' => 'text', 'label' => 'Client'],
                'location' => ['type' => 'text', 'label' => 'Location'],
            ], 'default' => [
                ['quote' => 'Hans helped us improve our return on advertising spend from 2x to 8x.', 'name' => 'Glazing Business', 'location' => 'Gold Coast'],
                ['quote' => "Hans helped us track where our enquiries were coming from and increase our leads. We'd happily recommend him.", 'name' => 'Caravan Business', 'location' => 'Melbourne'],
                ['quote' => "We've seen three times more bookings since Hans took over our Meta advertising.", 'name' => 'Restaurant', 'location' => 'Sydney'],
                ['quote' => 'Hans helped us establish our online presence and fill seats from day one.', 'name' => 'Restaurant', 'location' => 'Sunshine Coast'],
            ]],
        ],
    ],

    'about' => [
        'label' => 'About', 'anchor' => 'about', 'photo' => true, 'version' => 2,
        'help'  => '"A little bit about me.", your photo, credentials and the stats row.',
        'fields' => [
            'label'      => ['type' => 'text', 'label' => 'Small label', 'default' => 'About me'],
            'title'      => ['type' => 'text', 'label' => 'Heading', 'default' => 'A little bit'],
            'title_hl'   => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'about me.'],
            'lead'       => ['type' => 'text', 'label' => 'Sub-heading', 'default' => '17 years of experience, now working for your business.'],
            'paragraphs' => ['type' => 'textarea', 'label' => 'Text', 'help' => 'Leave an empty line between paragraphs.', 'rows' => 12, 'max' => 5000, 'default' =>
                "Over the past 17 years, I've worked across advertising, brand management, media planning and digital marketing in Australia and Sri Lanka.\n\n"
                . "From managing major brands at Ogilvy to leading paid media campaigns at Rebel Agency in Australia, my experience spans both traditional and digital marketing.\n\n"
                . "I established Hans Digital to make that experience accessible to businesses of all sizes.\n\n"
                . "I believe small businesses deserve the same strategic thinking, attention to detail and performance accountability as major brands.\n\n"
                . 'When you work with Hans Digital, you work directly with me. Someone who takes the time to understand your business, your customers and your ambitions.'],
            'creds_title' => ['type' => 'text', 'label' => 'Credentials heading', 'default' => 'Experience & credentials'],
            'creds'      => ['type' => 'list', 'label' => 'Credentials', 'default' => [
                "Master's in Strategic Marketing",
                '17 years in advertising and marketing',
                '4+ years of hands-on digital advertising experience',
                'Former Key Account Director, Ogilvy',
                'Former Head of Paid Media, Rebel Agency',
                'Young Spikes Gold Winner, APAC, 2019',
                'Two Effie Bronze Awards',
                'Member of the Australian Marketing Institute',
            ], 'max' => 14],
            'stats'      => ['type' => 'repeater', 'label' => 'Stats row', 'item' => 'Stat', 'max' => 4, 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Big text'],
                'text'  => ['type' => 'text', 'label' => 'Small text'],
            ], 'default' => [
                ['title' => '17 years', 'text' => 'Industry experience'],
                ['title' => 'Global brands', 'text' => 'International brand experience'],
                ['title' => 'Personal', 'text' => 'Work directly with me'],
            ]],
        ],
    ],

    'band2' => [
        'label' => 'Band 2', 'anchor' => '', 'version' => 2,
        'help'  => 'The orange scrolling strip under About.',
        'fields' => [
            'items' => ['type' => 'list', 'label' => 'Words', 'default' => ['Big brand thinking', 'Small business growth', 'Personal attention', 'Practical advice', 'No obligation'], 'max' => 20],
        ],
    ],

    'brands' => [
        'label' => 'Brands', 'anchor' => '', 'version' => 2,
        'help'  => 'The grid of brand names.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Brands'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Selected brands from'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'my career.'],
            'brands'   => ['type' => 'list', 'label' => 'Brand names', 'default' => ['Coca-Cola', 'Sri Lanka Telecom', 'Mobitel', 'Perfetti Van Melle', 'Pidilite', 'NDB Bank', 'Union Assurance', 'S-lon', 'Emerald'], 'max' => 36],
            'note'     => ['type' => 'textarea', 'label' => 'Note under the grid', 'default' => "Selected brands I've worked with throughout my agency and corporate marketing career.", 'rows' => 2],
        ],
    ],

    'audit' => [
        'label' => 'Free audit', 'anchor' => '', 'version' => 2,
        'help'  => '"Before you spend more..." and the three steps.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Your free performance audit'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Before you spend more, find out'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'what could work better.'],
            'intro'    => ['type' => 'textarea', 'label' => 'Intro text', 'help' => 'Leave an empty line between paragraphs.', 'default' => "You don't need to know everything about digital marketing. That's my job.\n\nMy free performance audit helps you understand where your business stands, what's holding it back and where your next opportunities are.", 'rows' => 5],
            'steps'    => ['type' => 'repeater', 'label' => 'Steps', 'item' => 'Step', 'max' => 6, 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Title'],
                'text'  => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
            ], 'default' => [
                ['title' => 'Tell me about your business.', 'text' => 'Answer a few simple questions about your business, goals and current marketing challenges.'],
                ['title' => "I'll take a closer look.", 'text' => "I'll assess your digital presence, advertising and performance tracking based on the information available."],
                ['title' => 'Get a clearer direction.', 'text' => 'Understand what could be improved and where to focus your marketing investment.'],
            ]],
        ],
    ],

    'cta' => [
        'label' => 'Call to action', 'anchor' => '', 'version' => 2,
        'help'  => 'The orange box at the bottom of the page.',
        'fields' => [
            'title'     => ['type' => 'text', 'label' => 'Heading', 'default' => "Let's find your next opportunity for growth."],
            'text'      => ['type' => 'text', 'label' => 'Text', 'default' => 'More visibility. More customers. Better marketing decisions.'],
            'button'    => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
            'note'      => ['type' => 'text', 'label' => 'Small line under the button', 'default' => 'No commitment. No obligation. Just practical advice.'],
            'call_text' => ['type' => 'text', 'label' => 'Book a Call line', 'default' => 'Prefer a conversation?'],
            'call_link' => ['type' => 'text', 'label' => 'Book a Call link text', 'default' => 'Book a Call.'],
        ],
    ],
];
