<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(): View
    {
        return view('services.index', [
            'metaTitle' => 'Residential Painting Services in San Antonio, TX | Contreras Painting',
            'metaDescription' => 'Explore our full range of interior, exterior, cabinet painting, staining, and drywall repair services in San Antonio. Free estimates & $0 upfront.',
            'services' => config('services_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Services', 'url' => route('services.index')],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $services = config('services_data');

        abort_unless(isset($services[$slug]), 404);

        $service = $services[$slug];
        $otherServices = collect($services)->except($slug)->all();

        return view('services.show', [
            'metaTitle' => $service['meta_title'],
            'metaDescription' => $service['meta_description'],
            'service' => $service,
            'otherServices' => $otherServices,
            'areas' => config('areas_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Services', 'url' => route('services.index')],
                ['name' => $service['name'], 'url' => route('services.show', $slug)],
            ],
        ]);
    }
}
