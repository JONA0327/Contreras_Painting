<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AreaController extends Controller
{
    public function index(): View
    {
        return view('areas.index', [
            'metaTitle' => 'Service Areas | House Painters Across Greater San Antonio, TX',
            'metaDescription' => 'Serving Greater San Antonio since 2003 — Stone Oak, Alamo Heights, Helotes, Boerne & Bexar County. Free estimates and $0 upfront payment.',
            'areas' => config('areas_data'),
            'services' => config('services_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Service Areas', 'url' => route('areas.index')],
            ],
        ]);
    }

    public function show(string $slug): View
    {
        $areas = config('areas_data');

        abort_unless(isset($areas[$slug]), 404);

        $area = $areas[$slug];
        $otherAreas = collect($areas)->except($slug)->all();

        return view('areas.show', [
            'metaTitle' => $area['meta_title'],
            'metaDescription' => $area['meta_description'],
            'area' => $area,
            'otherAreas' => $otherAreas,
            'services' => config('services_data'),
            'breadcrumbs' => [
                ['name' => 'Home', 'url' => route('home')],
                ['name' => 'Service Areas', 'url' => route('areas.index')],
                ['name' => $area['name'], 'url' => route('areas.show', $slug)],
            ],
        ]);
    }
}
