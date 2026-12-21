<?php
/**
 * Home page: editable sections, in page order.
 * Edited in Admin > Pages > Home. 'default' is the original text.
 */
return [

    'hero' => [
        'label' => 'Hero', 'anchor' => '', 'photo' => true,
        'help'  => 'The first thing visitors see: your name, photo, intro, stats and buttons.',
        'fields' => [
            'badge'      => ['type' => 'text', 'label' => 'Small badge above the name', 'default' => 'Independent digital marketing consultant'],
            'title'      => ['type' => 'text', 'label' => 'Name (first part)', 'default' => "I'm Hans"],
            'title_hl'   => ['type' => 'text', 'label' => 'Name (orange part)', 'default' => 'Wickramasinghe'],
            'subtitle'   => ['type' => 'text', 'label' => 'Line under the name', 'default' => 'Digital marketing consultant based in Brisbane'],
            'stat1'      => ['type' => 'text', 'label' => 'Left stat 1: big text', 'default' => '17 years'],
            'stat1_text' => ['type' => 'textarea', 'label' => 'Left stat 1: small text', 'default' => "Advertising & marketing\nexperience", 'rows' => 2],
            'stat2'      => ['type' => 'text', 'label' => 'Left stat 2: big text', 'default' => 'Global brands'],
            'stat2_text' => ['type' => 'textarea', 'label' => 'Left stat 2: small text', 'default' => "Including Coca-Cola, Nestlé\nand Sri Lanka Telecom", 'rows' => 2],
            'cta'        => ['type' => 'text', 'label' => 'Main button', 'default' => 'Get Your Free Performance Audit'],
            'cta2'       => ['type' => 'text', 'label' => 'Second button (Book a Call)', 'default' => 'Book a Call'],
            'quote'      => ['type' => 'textarea', 'label' => 'Quote (right side)', 'default' => 'Big brand thinking for small businesses, tradies, startups, ecommerce brands, charities and sports clubs.', 'rows' => 3],
            'tags'       => ['type' => 'list', 'label' => 'Tags (right side)', 'default' => ['Google Ads', 'Meta Ads', 'SEO', 'Strategy', 'Tracking', 'Conversion'], 'max' => 12],
            'micro'      => ['type' => 'text', 'label' => 'Small line at the bottom', 'default' => '9 simple questions. Personally reviewed. No obligation.'],
        ],
    ],

    'band1' => [
        'label' => 'Band 1', 'anchor' => '',
        'help'  => 'The dark scrolling strip under the hero.',
        'fields' => [
            'items' => ['type' => 'list', 'label' => 'Words', 'default' => ['Google Ads', 'Meta Ads', 'SEO', 'Strategy', 'Creative', 'Conversion', 'Measurement', 'LinkedIn Ads', 'Brand'], 'max' => 20],
        ],
    ],

    'business' => [
        'label' => 'Your business', 'anchor' => '',
        'help'  => '"Is your digital marketing working for you?" and the list of problems.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Your business'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Is your digital marketing'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'working for you?'],
            'lead'     => ['type' => 'textarea', 'label' => 'Intro text', 'default' => "Running a business is demanding enough. Understanding whether your marketing is working shouldn't make it harder.", 'rows' => 3],
            'cta'      => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
            'problems' => ['type' => 'list', 'label' => 'Problems', 'default' => [
                'Spending on advertising but not getting enough customers?',
                'Getting enquiries that rarely turn into sales?',
                'Struggling to stand out from competitors?',
                'Unsure where to invest your marketing budget?',
                'Getting reports without understanding the results?',
            ], 'max' => 10],
            'note'     => ['type' => 'textarea', 'label' => 'Note under the problems', 'default' => 'Every business is different. Finding the right solution starts with asking the right questions.', 'rows' => 2],
        ],
    ],

    'approach' => [
        'label' => 'Approach', 'anchor' => 'approach',
        'help'  => '"Strategy before spend." and the five numbered areas (accordion).',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'My approach'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Strategy'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'before spend.'],
            'intro'    => ['type' => 'textarea', 'label' => 'Intro text', 'default' => 'Before recommending where to invest your marketing budget, I look at five fundamental areas of your business.', 'rows' => 2],
            'cta'      => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
            'items'    => ['type' => 'repeater', 'label' => 'Areas', 'item' => 'Area', 'max' => 8, 'fields' => [
                'title'    => ['type' => 'text', 'label' => 'Title'],
                'tags'     => ['type' => 'list', 'label' => 'Tags (one per line)', 'max' => 6],
                'question' => ['type' => 'text', 'label' => 'Bold question'],
                'text'     => ['type' => 'textarea', 'label' => 'Text', 'rows' => 3],
            ], 'default' => [
                ['title' => 'Audience', 'tags' => ['Customer research', 'Targeting', 'Personas'], 'question' => 'Are you reaching the right people?', 'text' => 'I look at who your best customers are, where they spend time online and whether your marketing is actually reaching them.'],
                ['title' => 'Offer', 'tags' => ['Positioning', 'Value proposition', 'Pricing'], 'question' => 'Why should customers choose you?', 'text' => 'A strong offer makes every dollar of advertising work harder. We make sure customers instantly understand why you are the right choice.'],
                ['title' => 'Creative', 'tags' => ['Ad copy', 'Visual direction', 'Messaging'], 'question' => 'Is your message encouraging action?', 'text' => 'Big brand creative thinking, applied to your business: clear messages and visuals that stop the scroll and drive action.'],
                ['title' => 'Conversion', 'tags' => ['Landing pages', 'Forms & calls', 'User journey'], 'question' => 'Is it easy for customers to take the next step?', 'text' => 'Traffic means nothing if visitors do not convert. I look at the path from first click to enquiry or sale and remove the friction.'],
                ['title' => 'Measurement', 'tags' => ['Conversion tracking', 'GA4 & GTM', 'Reporting'], 'question' => 'Do you know what is delivering results?', 'text' => 'Clear tracking connects your marketing investment to real business results, so you know exactly what is working.'],
            ]],
        ],
    ],

    'about' => [
        'label' => 'About', 'anchor' => 'about', 'photo' => true,
        'help'  => '"Who is Hans?", your photo, credentials and the stats row.',
        'fields' => [
            'label'      => ['type' => 'text', 'label' => 'Small label', 'default' => 'About me'],
            'title'      => ['type' => 'text', 'label' => 'Heading', 'default' => 'Who is'],
            'title_hl'   => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'Hans?'],
            'paragraphs' => ['type' => 'textarea', 'label' => 'Text', 'help' => 'Leave an empty line between paragraphs.', 'rows' => 10, 'max' => 4000, 'default' =>
                "I'm Hans Wickramasinghe, an independent digital marketing consultant based in Brisbane.\n\n"
                . "Over the past 17 years, I've worked across advertising, brand management, marketing strategy and digital performance marketing, with internationally recognised brands including Coca-Cola, as well as growing local businesses.\n\n"
                . "I bring the strategic thinking of a big brand marketer and the practical approach of a hands-on digital specialist. You work directly with me, from the first conversation through to strategy and execution."],
            'creds'      => ['type' => 'list', 'label' => 'Credentials', 'default' => ["Master's degree in Strategic Marketing", 'Member, Australian Marketing Institute', 'Spikes Asia Gold, 2019', 'Two Effie Bronze awards'], 'max' => 10],
            'stats'      => ['type' => 'repeater', 'label' => 'Stats row', 'item' => 'Stat', 'max' => 4, 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Big text'],
                'text'  => ['type' => 'text', 'label' => 'Small text'],
            ], 'default' => [
                ['title' => '17 years', 'text' => 'Advertising & marketing'],
                ['title' => 'Global brands', 'text' => 'International experience'],
                ['title' => 'Independent', 'text' => 'Work directly with me'],
            ]],
        ],
    ],

    'band2' => [
        'label' => 'Band 2', 'anchor' => '',
        'help'  => 'The orange scrolling strip under About.',
        'fields' => [
            'items' => ['type' => 'list', 'label' => 'Words', 'default' => ['Big brand experience', 'Personal attention', 'Practical advice', 'No obligation'], 'max' => 20],
        ],
    ],

    'brands' => [
        'label' => 'Brands', 'anchor' => '',
        'help'  => 'The grid of brand names.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Brands'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Selected brands from'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'my career.'],
            'brands'   => ['type' => 'list', 'label' => 'Brand names', 'default' => ['Coca-Cola', 'Sprite', 'Fanta', 'Minute Maid', 'Sri Lanka Telecom', 'Mobitel', 'Nestlé', 'Pidilite', 'Union Assurance', 'S-lon', 'Emerald', 'The Seat Shop'], 'max' => 36],
            'note'     => ['type' => 'textarea', 'label' => 'Note under the grid', 'default' => 'Brand experience reflects work undertaken throughout my agency and corporate marketing career.', 'rows' => 2],
        ],
    ],

    'audit' => [
        'label' => 'Free audit', 'anchor' => '',
        'help'  => '"Before you spend more..." and the three steps.',
        'fields' => [
            'label'    => ['type' => 'text', 'label' => 'Small label', 'default' => 'Your free performance audit'],
            'title'    => ['type' => 'text', 'label' => 'Heading', 'default' => 'Before you spend more, find out'],
            'title_hl' => ['type' => 'text', 'label' => 'Heading (orange part)', 'default' => 'what could work better.'],
            'intro'    => ['type' => 'textarea', 'label' => 'Intro text', 'default' => "You don't need to know what's wrong with your marketing, which platforms to use or how much to spend. That's where I come in.", 'rows' => 3],
            'steps'    => ['type' => 'repeater', 'label' => 'Steps', 'item' => 'Step', 'max' => 6, 'fields' => [
                'title' => ['type' => 'text', 'label' => 'Title'],
                'text'  => ['type' => 'textarea', 'label' => 'Text', 'rows' => 2],
            ], 'default' => [
                ['title' => 'Tell me about your business.', 'text' => 'Answer nine simple questions about your business, goals and current marketing challenges.'],
                ['title' => "I'll take a closer look.", 'text' => "I'll personally review your responses and assess your digital presence based on the information available."],
                ['title' => 'Get a clearer direction.', 'text' => 'Receive practical recommendations on what to improve and where to focus your marketing investment.'],
            ]],
        ],
    ],

    'cta' => [
        'label' => 'Call to action', 'anchor' => '',
        'help'  => 'The dark box at the bottom of the page.',
        'fields' => [
            'title'  => ['type' => 'text', 'label' => 'Heading', 'default' => "Let's find your next opportunity."],
            'text'   => ['type' => 'text', 'label' => 'Text', 'default' => 'No automated scores. No obligation. Just practical advice.'],
            'button' => ['type' => 'text', 'label' => 'Button', 'default' => 'Get Your Free Performance Audit'],
        ],
    ],
];
