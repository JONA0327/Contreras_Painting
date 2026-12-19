@extends('layouts.app')

@section('content')
    {{-- SECCIÓN 1: HERO SECTION --}}
    <section class="relative overflow-hidden bg-brand-gray-soft">
        {{-- Dark Navy Left Backdrop / Split Hero --}}
        <div class="stucco-dark-bg relative">
            <div class="pointer-events-none absolute -left-20 top-10 h-80 w-80 rounded-full bg-brand-blue/30 blur-3xl"></div>
            <div class="pointer-events-none absolute bottom-0 right-10 h-80 w-80 rounded-full bg-brand-crimson/20 blur-3xl"></div>

            <div class="relative mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 sm:py-20 lg:grid-cols-12 lg:gap-12 lg:px-8 lg:py-24">
                {{-- Left Copy Column --}}
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 font-heading text-xs font-extrabold uppercase tracking-[0.16em] text-white backdrop-blur-sm">
                        <span class="h-2 w-2 rounded-full bg-brand-crimson"></span>
                        <span>SERVING SAN ANTONIO SINCE 2003 &bull; FULLY INSURED</span>
                    </div>

                    <h1 class="mt-5 font-heading text-4xl font-black leading-[1.08] text-white sm:text-5xl lg:text-[54px]">
                        Trusted San Antonio House Painters — <span class="text-brand-crimson-light underline decoration-brand-crimson decoration-4 underline-offset-4">Zero Money Upfront.</span>
                    </h1>

                    <p class="mt-5 max-w-2xl text-base leading-relaxed text-slate-200 sm:text-lg">
                        Transform your home&rsquo;s interior and exterior with precision craftsmanship. You don&rsquo;t pay a dime until the job is finished and you are 100% satisfied.
                    </p>

                    <div class="mt-8 flex flex-wrap items-center gap-4">
                        <button
                            type="button"
                            @click="$dispatch('open-quote-modal')"
                            class="btn-primary px-8 py-4 text-sm shadow-xl"
                        >
                            <span>Get My Free Estimate</span>
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                        </button>

                        <a href="tel:{{ $site['phone_e164'] }}" class="btn-outline-light px-8 py-4 text-sm">
                            <svg class="h-4 w-4 text-brand-crimson-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            <span>Call {{ $site['phone_display'] }}</span>
                        </a>
                    </div>

                    <div class="mt-7 flex flex-wrap items-center gap-x-6 gap-y-2 text-xs font-semibold text-slate-300">
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            5.0 Rated Across San Antonio
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            Sherwin-Williams &amp; Benjamin Moore
                        </span>
                        <span class="inline-flex items-center gap-1.5">
                            <svg class="h-4 w-4 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                            English &amp; Spanish
                        </span>
                    </div>
                </div>

                {{-- Right Visual Showcase Card --}}
                <div class="lg:col-span-5">
                    <div class="relative">
                        <div class="overflow-hidden rounded-3xl border-4 border-white/15 bg-brand-navy-surface shadow-2xl">
                            <img
                                src="{{ asset('images/hero-exterior-home.jpg') }}"
                                alt="Freshly painted San Antonio stucco and limestone residence by Contreras Painting Services"
                                class="aspect-[4/3] w-full object-cover"
                                fetchpriority="high"
                            >
                        </div>

                        {{-- Floating USP Badge --}}
                        <div class="mt-4 flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-xl sm:absolute sm:-bottom-6 sm:-left-6 sm:mt-0 sm:max-w-xs">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-brand-crimson text-white font-heading text-lg font-black">
                                $0
                            </div>
                            <div>
                                <p class="font-heading text-sm font-extrabold text-brand-navy">Zero Deposit Policy</p>
                                <p class="text-xs text-brand-body">Pay only after final walkthrough &amp; 100% approval.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Trust Bar (3 Icons Below Hero) --}}
        <div class="relative z-10 mx-auto max-w-7xl px-4 pb-12 pt-8 sm:px-6 lg:px-8 lg:pt-12">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-heading text-lg font-extrabold text-brand-navy">$0 Down Payment</h2>
                        <p class="mt-1 text-sm text-brand-body">Pay only upon final walkthrough.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-blue-light text-brand-blue">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-heading text-lg font-extrabold text-brand-navy">20+ Years Experience</h2>
                        <p class="mt-1 text-sm text-brand-body">Local Bexar County specialists.</p>
                    </div>
                </div>

                <div class="flex items-start gap-4 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-card">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z" /></svg>
                    </div>
                    <div>
                        <h2 class="font-heading text-lg font-extrabold text-brand-navy">Clean &amp; Respectful Crew</h2>
                        <p class="mt-1 text-sm text-brand-body">Full protection for floors &amp; landscaping.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECCIÓN 2: NUESTRA GARANTÍA (DIFERENCIADOR CLAVE) --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <span class="section-eyebrow">Our Zero-Risk Promise</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    Why San Antonio Homeowners Choose Contreras Painting
                </h2>
                <p class="mt-5 text-base leading-relaxed text-brand-body sm:text-lg">
                    Hiring a painting contractor shouldn&rsquo;t feel like a gamble. At Contreras Painting Services, we eliminate the risk. Unlike contractors who demand large deposits and disappear, we back our workmanship with a simple promise: <strong class="font-bold text-brand-navy">No Money Upfront Until We Finish.</strong> From thorough surface preparation to the final cleanup, we treat your home like our own.
                </p>

                <div class="mt-8 grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-2xl border border-slate-200 bg-brand-gray-soft p-5">
                        <p class="font-heading text-2xl font-black text-brand-crimson">Since 2003</p>
                        <p class="mt-1 text-sm text-brand-body">Over two decades repainting Greater San Antonio homes.</p>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-brand-gray-soft p-5">
                        <p class="font-heading text-2xl font-black text-brand-navy">Fully Insured</p>
                        <p class="mt-1 text-sm text-brand-body">Protected crews, itemized quotes, zero surprise fees.</p>
                    </div>
                </div>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn-navy">
                        Learn About Our Story
                    </a>
                    <a href="{{ route('reviews') }}" class="btn-outline-navy">
                        See Before &amp; After Work
                    </a>
                </div>
            </div>

            <div class="lg:col-span-6">
                @php $featuredSlider = $reviewsData['before_after_projects'][0]; @endphp
                <x-before-after-slider
                    :before-image="$featuredSlider['before_image']"
                    :after-image="$featuredSlider['after_image']"
                    :title="$featuredSlider['title']"
                    :location="$featuredSlider['location']"
                    :summary="$featuredSlider['summary']"
                    :category-label="$featuredSlider['category_label']"
                />
            </div>
        </div>
    </section>

    {{-- SECCIÓN 3: RESUMEN DE SERVICIOS --}}
    <section class="bg-brand-gray/55 py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">What Services We Offer</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                        Complete Residential Painting Services
                    </h2>
                    <p class="mt-3 text-base text-brand-body">
                        Dedicated surface preparation and premium coatings engineered for South Texas homes.
                    </p>
                </div>
                <a href="{{ route('services.index') }}" class="btn-outline-navy shrink-0">
                    Explore All Services &rarr;
                </a>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($services as $slug => $service)
                    <article class="card-surface group relative flex flex-col overflow-hidden">
                        <div class="relative aspect-[16/10] overflow-hidden bg-slate-200">
                            <img
                                src="{{ asset($service['image']) }}"
                                alt="{{ $service['name'] }} in San Antonio, TX"
                                class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                loading="lazy"
                            >
                            <span class="absolute left-4 top-4 rounded-full bg-brand-navy/90 px-3 py-1 font-heading text-xs font-extrabold text-white">
                                {{ $service['number'] }}
                            </span>
                        </div>

                        <div class="relative flex flex-1 flex-col p-6">
                            {{-- Watermarked number echoing existing Rakar theme motif --}}
                            <span class="pointer-events-none absolute right-5 top-3 font-heading text-5xl font-black text-brand-gray/70">
                                {{ $service['number'] }}
                            </span>

                            <div class="mb-3 flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                                <x-service-icon :name="$service['icon']" class="h-5 w-5" />
                            </div>

                            <h3 class="font-heading text-xl font-extrabold text-brand-navy transition group-hover:text-brand-crimson">
                                <a href="{{ route('services.show', $slug) }}">{{ $service['short_name'] === 'Cabinet Refinishing' ? 'Cabinet Refinishing' : $service['name'] }}</a>
                            </h3>

                            <p class="mt-2.5 flex-1 text-sm leading-relaxed text-brand-body">
                                {{ $service['card_summary'] }}
                            </p>

                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">
                                <a href="{{ route('services.show', $slug) }}" class="inline-flex items-center gap-1.5 font-heading text-xs font-extrabold uppercase tracking-wider text-brand-crimson transition hover:gap-2.5">
                                    <span>View Service</span>
                                    <span>&rarr;</span>
                                </a>
                                <button
                                    type="button"
                                    @click="$dispatch('open-quote-modal', { service: @js($service['quote_value']) })"
                                    class="text-xs font-bold text-brand-blue hover:text-brand-navy"
                                >
                                    Free Quote
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach

                {{-- 6th CTA Card in 3x2 Grid --}}
                <div class="stucco-dark-bg flex flex-col justify-between rounded-3xl p-8 text-white shadow-card">
                    <div>
                        <span class="inline-flex rounded-full bg-brand-crimson px-3.5 py-1 font-heading text-xs font-extrabold uppercase tracking-wider text-white">
                            Fast Photo Quote
                        </span>
                        <h3 class="mt-4 font-heading text-2xl font-black text-white">
                            Have a Custom Home Painting Project?
                        </h3>
                        <p class="mt-3 text-sm leading-relaxed text-slate-300">
                            Text photos of your walls, exterior, cabinets, or fence to <strong class="text-white">{{ $site['phone_display'] }}</strong> or upload them online for a rapid, no-obligation estimate.
                        </p>
                    </div>

                    <div class="mt-8 space-y-3">
                        <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary w-full">
                            Request Free Estimate
                        </button>
                        <a href="sms:{{ $site['phone_e164'] }}" class="btn-outline-light w-full">
                            Text Photos Now
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- SECCIÓN 4: NUESTRO PROCESO EN 4 PASOS --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Simple &amp; Transparent</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    How Our Stress-Free Painting Process Works
                </h2>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @php
                    $steps = [
                        [
                            'num' => '01',
                            'title' => 'Request Your Free Quote',
                            'copy' => 'Call, text photos, or fill out our quick form. We provide clear, itemized pricing with zero hidden fees.',
                        ],
                        [
                            'num' => '02',
                            'title' => 'Meticulous Prep Work',
                            'copy' => 'We cover furniture and floors, wash exterior surfaces, scrape loose paint, and seal every crack.',
                        ],
                        [
                            'num' => '03',
                            'title' => 'Precision Painting',
                            'copy' => 'We apply premium Sherwin-Williams or Benjamin Moore paints for lasting beauty and durability.',
                        ],
                        [
                            'num' => '04',
                            'title' => 'Final Walkthrough & Payment',
                            'copy' => 'You inspect every detail with us. Only when you’re thrilled with the result do you pay.',
                        ],
                    ];
                @endphp

                @foreach($steps as $step)
                    <div class="relative rounded-3xl border border-slate-200/90 bg-brand-gray-soft/60 p-6 transition hover:border-brand-crimson/40 hover:bg-white hover:shadow-card">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-brand-navy font-heading text-lg font-black text-white">
                                {{ $step['num'] }}
                            </span>
                            @if($loop->last)
                                <span class="rounded-full bg-brand-crimson-light px-3 py-1 font-heading text-[11px] font-extrabold uppercase text-brand-crimson">$0 Until Done</span>
                            @endif
                        </div>
                        <h3 class="font-heading text-lg font-extrabold text-brand-navy">{{ $step['title'] }}</h3>
                        <p class="mt-2.5 text-sm leading-relaxed text-brand-body">{{ $step['copy'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- TRANSPARENT PRICING GUIDE BAND (Honoring Current Site's Signature Dark Navy Section) --}}
    <section class="stucco-dark-bg py-16 text-white sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <p class="inline-flex items-center gap-2 font-heading text-xs font-extrabold uppercase tracking-[0.2em] text-brand-crimson-light">
                    <span class="inline-block h-0.5 w-6 bg-brand-crimson"></span>
                    <span>Transparent Local Pricing</span>
                </p>
                <h2 class="mt-3 font-heading text-3xl font-black text-white sm:text-4xl">
                    Affordable Plans Starting At
                </h2>
                <p class="mt-3 text-sm text-slate-300 sm:text-base">
                    Every San Antonio home is unique. Request a free on-site or photo quote for exact itemized pricing — always with $0 upfront.
                </p>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-4">
                @foreach($site['pricing_guides'] as $plan)
                    <div class="flex flex-col rounded-2xl bg-white p-6 text-brand-navy shadow-xl {{ $plan['featured'] ? 'ring-4 ring-brand-crimson' : '' }}">
                        <div class="flex items-center justify-between">
                            <span class="font-heading text-sm font-extrabold uppercase tracking-wider text-brand-blue">{{ $plan['tier'] }}</span>
                            @if($plan['featured'])
                                <span class="rounded-full bg-brand-crimson px-2.5 py-0.5 font-heading text-[10px] font-extrabold uppercase text-white">Popular</span>
                            @endif
                        </div>
                        <p class="mt-3 font-heading text-2xl font-black text-brand-navy">{{ $plan['range'] }}</p>
                        <p class="mt-1 text-xs font-medium text-slate-500">{{ $plan['subtitle'] }}</p>

                        <ul class="mt-5 flex-1 space-y-2.5 border-t border-slate-100 pt-5 text-xs text-brand-body">
                            @foreach($plan['points'] as $point)
                                <li class="flex items-start gap-2">
                                    <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-crimson" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                    <span>{{ $point }}</span>
                                </li>
                            @endforeach
                        </ul>

                        <button
                            type="button"
                            @click="$dispatch('open-quote-modal')"
                            class="mt-6 w-full {{ $plan['featured'] ? 'btn-primary' : 'btn-navy' }} py-3 text-xs"
                        >
                            Get Exact Quote
                        </button>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- SECCIÓN 5: RESEÑAS Y ÁREAS DE COBERTURA --}}
    <section class="bg-brand-gray/45 py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 items-start gap-12 lg:grid-cols-12">
                {{-- Service Areas Column --}}
                <div class="lg:col-span-6">
                    <span class="section-eyebrow">Local San Antonio Specialists</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                        Proudly Serving Greater San Antonio Neighborhoods
                    </h2>
                    <p class="mt-4 text-base leading-relaxed text-brand-body">
                        From historic homes in Alamo Heights to modern residences in Stone Oak, Helotes, and Boerne, our local team delivers reliable results across Bexar County.
                    </p>

                    <div class="mt-7 grid grid-cols-1 gap-4 sm:grid-cols-2">
                        @foreach($areas as $slug => $area)
                            <a href="{{ route('areas.show', $slug) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-crimson hover:shadow-md">
                                <div class="flex items-center justify-between">
                                    <h3 class="font-heading text-lg font-extrabold text-brand-navy group-hover:text-brand-crimson">
                                        {{ $area['name'] }}
                                    </h3>
                                    <span class="text-brand-crimson transition group-hover:translate-x-1">&rarr;</span>
                                </div>
                                <p class="mt-1 text-xs font-semibold text-brand-blue">ZIP: {{ implode(', ', $area['zip_codes']) }}</p>
                                <p class="mt-2 line-clamp-2 text-xs leading-relaxed text-brand-body">
                                    {{ $area['subtitle'] }}
                                </p>
                            </a>
                        @endforeach
                    </div>

                    <div class="mt-6">
                        <a href="{{ route('areas.index') }}" class="font-heading text-sm font-extrabold text-brand-navy underline decoration-brand-crimson decoration-2 underline-offset-4 hover:text-brand-crimson">
                            View All Greater San Antonio Service Areas &rarr;
                        </a>
                    </div>
                </div>

                {{-- Homeowner Testimonials Preview --}}
                <div class="lg:col-span-6">
                    <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-slate-100 pb-5">
                            <div>
                                <p class="font-heading text-xs font-extrabold uppercase tracking-widest text-brand-crimson">5-Star Homeowner Feedback</p>
                                <h3 class="mt-1 font-heading text-2xl font-black text-brand-navy">What Your Neighbors Say</h3>
                            </div>
                            <div class="rounded-2xl bg-brand-gray-soft px-4 py-2 text-center">
                                <div class="flex items-center justify-center gap-0.5 text-amber-400">
                                    @for($i = 0; $i < 5; $i++)
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <p class="mt-0.5 text-[11px] font-bold text-brand-navy">{{ $reviewsData['rating_summary']['score'] }} / 5.0 Google</p>
                            </div>
                        </div>

                        <div class="mt-6 space-y-5">
                            @foreach(array_slice($reviewsData['reviews'], 0, 3) as $review)
                                <blockquote class="rounded-2xl bg-brand-gray-soft/75 p-4">
                                    <p class="text-sm leading-relaxed text-brand-navy">&ldquo;{{ $review['text'] }}&rdquo;</p>
                                    <footer class="mt-3 flex items-center justify-between text-xs">
                                        <span class="font-heading font-bold text-brand-navy">{{ $review['author'] }} &bull; <span class="text-brand-blue">{{ $review['location'] }}</span></span>
                                        <span class="font-semibold text-brand-crimson">{{ $review['service'] }}</span>
                                    </footer>
                                </blockquote>
                            @endforeach
                        </div>

                        <div class="mt-6 flex flex-wrap items-center justify-between gap-3">
                            <a href="{{ route('reviews') }}" class="btn-navy py-2.5 text-xs">
                                Read All Reviews &amp; Gallery
                            </a>
                            <a href="{{ $site['google_review_url'] }}" target="_blank" rel="noopener noreferrer" class="text-xs font-bold text-brand-blue hover:text-brand-crimson">
                                Leave Us a Google Review &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- HOME EXPRESS QUOTE SECTION --}}
    <section id="quote-form" class="bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <span class="section-eyebrow">Fast, No-Obligation Estimate</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    Ready to Transform Your San Antonio Home?
                </h2>
                <p class="mt-4 text-base leading-relaxed text-brand-body">
                    Fill out the form or text photos of your walls, cabinets, fence, or exterior directly to <a href="sms:{{ $site['phone_e164'] }}" class="font-bold text-brand-crimson underline">{{ $site['phone_display'] }}</a>. Remember: <strong class="text-brand-navy">$0 Money Upfront</strong> until we finish and you are 100% satisfied.
                </p>

                <ul class="mt-6 space-y-3 text-sm font-medium text-brand-navy">
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-crimson text-xs font-bold text-white">&check;</span>
                        Clear, itemized estimate with zero hidden fees
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-crimson text-xs font-bold text-white">&check;</span>
                        Upload up to 5 project photos for rapid pricing
                    </li>
                    <li class="flex items-center gap-3">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full bg-brand-crimson text-xs font-bold text-white">&check;</span>
                        Serving San Antonio, Stone Oak, Alamo Heights, Helotes &amp; Boerne
                    </li>
                </ul>
            </div>

            <div class="lg:col-span-7">
                <x-quote-form
                    title="Request Your Free Painting Estimate"
                    subtitle="Most requests receive a call or text back the same business day."
                />
            </div>
        </div>
    </section>
@endsection
