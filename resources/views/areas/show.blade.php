@extends('layouts.app')

@push('head-schemas')
    <x-schema-faq :faqs="$area['faqs']" />
@endpush

@section('content')
    <x-page-hero
        :eyebrow="'Local Painters Serving ' . $area['full_name'] . ' • ZIP: ' . implode(', ', $area['zip_codes'])"
        :title="$area['h1']"
        :subtitle="$area['subtitle']"
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Localized Copy + Highlights --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-6 lg:col-span-6">
                <div>
                    <span class="section-eyebrow">Serving {{ $area['name'] }} Since 2003</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy">
                        Residential Painting Built for {{ $area['name'] }} Homes
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-brand-body sm:text-lg">
                        {{ $area['localized_copy'] }}
                    </p>
                    <p class="mt-4 text-base leading-relaxed text-brand-body">
                        {{ $area['extended_copy'] }}
                    </p>
                </div>

                {{-- Neighborhoods & ZIPs --}}
                <div class="rounded-3xl border border-slate-200 bg-brand-gray-soft p-6">
                    <h3 class="font-heading text-base font-extrabold uppercase tracking-wider text-brand-navy">
                        Communities &amp; ZIP Codes We Serve Near {{ $area['name'] }}
                    </h3>
                    <div class="mt-3 flex flex-wrap gap-2">
                        @foreach($area['zip_codes'] as $zip)
                            <span class="rounded-full bg-brand-crimson px-3.5 py-1 font-heading text-xs font-extrabold text-white">ZIP {{ $zip }}</span>
                        @endforeach
                        @foreach($area['neighborhoods'] as $hood)
                            <span class="rounded-full bg-white px-3.5 py-1 text-xs font-semibold text-brand-navy shadow-sm">{{ $hood }}</span>
                        @endforeach
                    </div>
                </div>

                {{-- Local Highlights --}}
                <div>
                    <h3 class="font-heading text-xl font-extrabold text-brand-navy">Why {{ $area['name'] }} Homeowners Choose Us</h3>
                    <ul class="mt-4 space-y-3">
                        @foreach($area['highlights'] as $highlight)
                            <li class="flex items-start gap-3 text-sm text-brand-navy sm:text-base">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-crimson text-xs font-bold text-white">&check;</span>
                                <span>{{ $highlight }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Local Map --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 shadow-card">
                    <iframe
                        title="Contreras Painting Services in {{ $area['full_name'] }}"
                        src="https://maps.google.com/maps?q={{ $area['map_query'] }}&t=&z=12&ie=UTF8&iwloc=&output=embed"
                        class="h-[280px] w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>

            {{-- Right Column: Local Quote Form --}}
            <div class="lg:sticky lg:top-28 lg:col-span-6">
                <x-quote-form
                    :title="'Request a Free Estimate in ' . $area['name']"
                    subtitle="Fast on-site or photo estimates for homeowners in {{ implode(' & ', $area['zip_codes']) }} — always $0 money upfront."
                />
            </div>
        </div>
    </section>

    {{-- Services Available in This Area --}}
    <section class="bg-brand-gray-soft py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="max-w-2xl">
                <span class="section-eyebrow">Full-Service Residential Crew</span>
                <h2 class="mt-2 font-heading text-2xl font-black text-brand-navy sm:text-3xl">
                    Painting Services Available in {{ $area['name'] }}
                </h2>
            </div>

            <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-5">
                @foreach($services as $svcSlug => $svc)
                    <a href="{{ route('services.show', $svcSlug) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-crimson hover:shadow-md">
                        <div class="mb-3 flex h-10 w-10 items-center justify-center rounded-xl bg-brand-crimson-light text-brand-crimson">
                            <x-service-icon :name="$svc['icon']" class="h-5 w-5" />
                        </div>
                        <h3 class="font-heading text-sm font-extrabold text-brand-navy group-hover:text-brand-crimson">{{ $svc['name'] }}</h3>
                        <p class="mt-1.5 text-xs text-brand-blue">Learn more &rarr;</p>
                    </a>
                @endforeach
            </div>

            {{-- Local FAQs --}}
            @if(!empty($area['faqs']))
                <div class="mt-14 rounded-3xl border border-slate-200 bg-white p-6 shadow-card sm:p-8">
                    <h3 class="font-heading text-xl font-black text-brand-navy">{{ $area['name'] }} Painting FAQs</h3>
                    <div class="mt-5 grid grid-cols-1 gap-6 md:grid-cols-2">
                        @foreach($area['faqs'] as $faq)
                            <div>
                                <h4 class="font-heading text-base font-extrabold text-brand-navy">{{ $faq['question'] }}</h4>
                                <p class="mt-2 text-sm leading-relaxed text-brand-body">{{ $faq['answer'] }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Nearby Service Areas --}}
            <div class="mt-10 flex flex-wrap items-center gap-2 text-xs font-semibold text-brand-navy">
                <span class="uppercase tracking-wider text-slate-500">Nearby Service Areas:</span>
                @foreach($otherAreas as $otherSlug => $otherArea)
                    <a href="{{ route('areas.show', $otherSlug) }}" class="rounded-full bg-white px-4 py-1.5 shadow-sm transition hover:bg-brand-navy hover:text-white">
                        {{ $otherArea['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
