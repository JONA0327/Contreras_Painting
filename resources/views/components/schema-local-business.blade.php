@php
    $schema = [
        '@context' => 'https://schema.org',
        '@type' => ['HousePainter', 'HomeAndConstructionBusiness'],
        '@id' => config('site.domain').'/#organization',
        'name' => config('site.name'),
        'legalName' => config('site.legal_name'),
        'url' => config('site.domain'),
        'logo' => asset('images/logo-contreras-painting.png'),
        'image' => asset('images/hero-exterior-home.jpg'),
        'description' => config('site.footer_description'),
        'telephone' => config('site.phone_e164'),
        'email' => config('site.email'),
        'foundingDate' => (string) config('site.founded_year'),
        'priceRange' => '$$',
        'slogan' => config('site.usp_short'),
        'address' => [
            '@type' => 'PostalAddress',
            'addressLocality' => 'San Antonio',
            'addressRegion' => 'TX',
            'addressCountry' => 'US',
        ],
        'areaServed' => [
            ['@type' => 'City', 'name' => 'San Antonio'],
            ['@type' => 'AdministrativeArea', 'name' => 'Bexar County'],
            ['@type' => 'Place', 'name' => 'Stone Oak, San Antonio, TX'],
            ['@type' => 'City', 'name' => 'Alamo Heights'],
            ['@type' => 'City', 'name' => 'Helotes'],
            ['@type' => 'City', 'name' => 'Boerne'],
            ['@type' => 'City', 'name' => 'Fair Oaks Ranch'],
        ],
        'openingHoursSpecification' => [
            [
                '@type' => 'OpeningHoursSpecification',
                'dayOfWeek' => ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'],
                'opens' => '07:00',
                'closes' => '19:00',
            ],
        ],
        'hasOfferCatalog' => [
            '@type' => 'OfferCatalog',
            'name' => 'Residential Painting Services',
            'itemListElement' => collect(config('services_data', []))->values()->map(fn ($service) => [
                '@type' => 'Offer',
                'itemOffered' => [
                    '@type' => 'Service',
                    'name' => $service['name'],
                    'description' => $service['card_summary'],
                    'url' => route('services.show', $service['slug']),
                ],
            ])->all(),
        ],
    ];
@endphp
<script type="application/ld+json">{!! json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT) !!}</script>
