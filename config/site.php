<?php

return [
    'name' => 'Contreras Painting Services',
    'legal_name' => 'Contreras Painting LLC',
    'tagline' => 'Specialists in Residential Repainting',
    'domain' => 'https://contreraspaintingservices.com',
    'founded_year' => 2003,
    'years_experience' => '20+',

    // Contact & NAP (Consistent across site & JSON-LD Schema)
    'phone_display' => '(210) 980-8638',
    'phone_e164' => '+12109808638',
    'email' => 'info@contreraspaintingservices.com',
    'location_short' => 'San Antonio, TX & Surrounding Areas',
    'city' => 'San Antonio',
    'state' => 'TX',
    'country' => 'US',
    'hours_display' => 'Mon – Sat: 7:00 AM – 7:00 PM',
    'hours_long' => 'Monday – Saturday: 7:00 AM – 7:00 PM',

    // Core USP & Messaging
    'usp_short' => '$0 Money Up Front — Pay Only When 100% Satisfied',
    'top_bar_text' => 'Serving Greater San Antonio Since 2003 | $0 Down — Pay When 100% Satisfied | Call/Text: (210) 980-8638',
    'footer_description' => 'Trusted residential painters in San Antonio, TX since 2003. Fully insured, meticulous prep work, and zero upfront payment.',

    // Notifications & Integrations
    'lead_notification_email' => env('LEAD_NOTIFICATION_EMAIL', 'info@contreraspaintingservices.com'),
    'lead_webhook_url' => env('LEAD_WEBHOOK_URL'),
    'google_review_url' => env('GOOGLE_REVIEW_URL', 'https://www.google.com/search?q=Contreras+Painting+Services+San+Antonio+TX+reviews'),
    'whatsapp_number' => env('WHATSAPP_NUMBER', '12109808638'),

    // Social profiles
    'social' => [
        'facebook' => 'https://www.facebook.com/',
        'instagram' => 'https://www.instagram.com/',
    ],

    // Service Options for Forms
    'quote_service_options' => [
        'Exterior House Painting',
        'Interior Painting',
        'Cabinet Painting & Refinishing',
        'Deck & Fence Staining',
        'Drywall & Sheetrock Repair',
        'Full Home Repaint (Interior & Exterior)',
        'Other Residential Painting Project',
    ],

    // Optional Transparent Starting Ranges (carried over & modernized from existing site)
    'pricing_guides' => [
        [
            'tier' => 'Small Home',
            'range' => '$1,190 – $1,390',
            'subtitle' => 'Single-Story Exterior / Select Rooms',
            'featured' => false,
            'points' => [
                'Thorough surface prep & caulking',
                'Full masking & landscape protection',
                'Premium Sherwin-Williams or Benjamin Moore paints',
                '$0 money upfront until final walkthrough',
            ],
        ],
        [
            'tier' => 'Medium Home',
            'range' => '$1,490 – $1,790',
            'subtitle' => 'Two-Story Homes & Standard Interiors',
            'featured' => true,
            'points' => [
                'Full pressure wash & loose paint scraping',
                'High-flex elastomeric caulking & priming',
                'Crisp trim, fascia & soffit coverage',
                '$0 money upfront — pay only when 100% satisfied',
            ],
        ],
        [
            'tier' => 'Large Home',
            'range' => '$1,890+',
            'subtitle' => 'Large & Custom San Antonio Residences',
            'featured' => false,
            'points' => [
                'Multi-story stucco, brick & HardiePlank prep',
                'Dedicated experienced crew & daily cleanup',
                'HOA color-match compliance included',
                '$0 money upfront until final walkthrough',
            ],
        ],
        [
            'tier' => 'Special Project',
            'range' => 'Custom Quote',
            'subtitle' => 'Cabinets, Decks, Fences & Drywall',
            'featured' => false,
            'points' => [
                'Factory-smooth kitchen cabinet enamels',
                'Cedar fence, deck & pergola UV staining',
                'Seamless drywall & texture matching',
                'Fast text-a-photo or on-site estimate',
            ],
        ],
    ],
];
