<?php
/**
 * The 9-question audit. Must match the options in js/audit.js.
 * The server only accepts these exact answers for questions 1–6.
 */
return [
    'business_type' => ['label' => 'Business type', 'options' => [
        'Local service business', 'Retail or ecommerce', 'Professional services', 'Hospitality or tourism',
        'Healthcare or wellness', 'Education or training', 'Tech startup', 'Charity or not for profit', 'Sports club', 'Other',
    ]],
    'objective' => ['label' => 'Main objective', 'options' => [
        'Generate more enquiries or calls', 'Increase online sales', 'Increase bookings or store visits',
        'Build brand awareness', 'Improve Google and AI visibility', 'Improve existing marketing performance', 'Not sure yet',
    ]],
    'channels' => ['label' => 'Current channels', 'multi' => true, 'options' => [
        'Google Ads', 'Facebook and Instagram Ads', 'LinkedIn Ads', 'TikTok Ads', 'Spotify Ads',
        'SEO and organic search', 'Organic social media', 'Not currently doing digital marketing', 'Other',
    ]],
    'budget' => ['label' => 'Monthly ad spend (AUD)', 'options' => [
        'Not currently spending', 'Under $500', '$500 to $1,499', '$1,500 to $2,999', '$3,000 to $4,999',
        '$5,000 to $9,999', '$10,000 or more', 'Prefer to discuss',
    ]],
    'challenge' => ['label' => 'Biggest challenge', 'options' => [
        'Not getting enough enquiries or sales', 'Advertising costs are too high', 'Getting poor quality leads',
        'Website visitors are not converting', 'Competitors are more visible', 'Not sure what is working',
        "Don't know where to start", 'Other',
    ]],
    'tracking' => ['label' => 'Confidence in data', 'options' => [
        'Very confident. I track leads, sales and costs.', 'Somewhat confident. I track basic results.',
        "I receive reports but don't fully understand them.", "I don't have proper conversion tracking.", "I'm not sure.",
    ]],
    'website' => ['label' => 'Website / social links', 'text' => 1000],
    'goals'   => ['label' => 'Goals (3–6 months)', 'text' => 3000],
];
