<?php
/**
 * The 6-question audit. Questions 1–4 must match the options in js/audit.js:
 * the server only accepts these exact answers. Questions 5–6 are the
 * contact details (name, business name, email, phone).
 */
return [
    'business_type' => ['label' => 'Business type', 'options' => [
        'Local service business or tradie', 'Retail or ecommerce', 'Restaurant or hospitality', 'Professional services',
        'Startup or technology business', 'Charity or sports club', 'Other',
    ]],
    'objective' => ['label' => 'What they want to achieve', 'options' => [
        'More calls and enquiries', 'More sales or bookings', 'Greater brand awareness',
        'Better visibility on Google and AI search', 'Better returns from advertising',
    ]],
    'channels' => ['label' => 'Current marketing', 'multi' => true, 'exclusive' => [
        "I'm not actively marketing my business", "I'm not sure",
    ], 'options' => [
        'Google Ads', 'Facebook or Instagram Ads', 'SEO and organic search', 'Social media content',
        'Word of mouth and referrals', "I'm not actively marketing my business", "I'm not sure",
    ]],
    'challenge' => ['label' => 'Biggest challenge', 'options' => [
        "I'm not reaching enough potential customers", "I'm getting clicks but not enough enquiries",
        "My enquiries aren't turning into sales", "I'm spending money without knowing what works",
        'My competitors are more visible online', "I don't know where to start",
    ]],
];
