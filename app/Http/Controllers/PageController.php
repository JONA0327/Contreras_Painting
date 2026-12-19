<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PageController extends Controller
{
    public function home(): View
    {
        return view('pages.home', [
            'metaTitle' => 'Contreras Painting Services | Top-Rated House Painters in San Antonio, TX',
            'metaDescription' => 'Trusted San Antonio house painters since 2003. Interior, exterior & cabinet painting with $0 money upfront—pay only when 100% satisfied. Call (210) 980-8638 for a free quote!',
            'services' => config('services_data'),
            'areas' => config('areas_data'),
            'reviewsData' => config('reviews_data'),
        ]);
    }

    public function about(): View
    {
        return view('pages.about', [
            'metaTitle' => 'About Contreras Painting Services | San Antonio Painters Since 2003',
            'metaDescription' => 'Learn about Contreras Painting Services—over 20 years serving San Antonio homeowners with insured, honest craftsmanship and $0 money upfront.',
            'areas' => config('areas_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'About Us', 'url' => route('about')],
            ],
        ]);
    }

    public function reviews(): View
    {
        return view('pages.reviews', [
            'metaTitle' => 'Reviews & Before/After Gallery | Contreras Painting San Antonio',
            'metaDescription' => 'See real before-and-after house painting projects and 5-star reviews from homeowners across San Antonio, TX. Request your free estimate today.',
            'reviewsData' => config('reviews_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Reviews & Gallery', 'url' => route('reviews')],
            ],
        ]);
    }

    public function contact(): View
    {
        return view('pages.contact', [
            'metaTitle' => 'Contact Contreras Painting Services | Free Estimate in San Antonio',
            'metaDescription' => 'Request a free, no-obligation painting estimate in San Antonio, TX. Call or text photos to (210) 980-8638. $0 upfront until the job is done!',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Contact & Free Estimate', 'url' => route('contact')],
            ],
        ]);
    }

    public function privacy(): View
    {
        return view('pages.privacy', [
            'metaTitle' => 'Privacy Policy | Contreras Painting Services',
            'metaDescription' => 'Privacy Policy for Contreras Painting Services in San Antonio, TX. Learn how we protect your contact details and project photos.',
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Privacy Policy', 'url' => route('privacy')],
            ],
        ]);
    }
}
