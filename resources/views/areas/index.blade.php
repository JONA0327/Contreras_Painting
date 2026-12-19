@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="Greater San Antonio & Bexar County • Since 2003"
        title="Areas We Serve in Greater San Antonio"
        subtitle="Based in San Antonio since 2003, Contreras Painting Services provides residential painting throughout Bexar County and the Texas Hill Country corridor."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Featured Neighborhoods Grid --}}
    <section class="bg-brand-gray-soft py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2">
                @foreach($areas as $slug => $area)
                    <article class="card-surface flex flex-col overflow-hidden">
                        <div class="relative aspect-[16/9] overflow-hidden bg-slate-200">
                            <img
                                src="{{ asset($area['image']) }}"
                                alt="House Painters in {{ $area['full_name'] }}"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                            <div class="absolute bottom-4 left-4 flex flex-wrap gap-1.5">
                                @foreach($area['zip_codes'] as $zip)
                                    <span class="rounded-full bg-brand-navy/90 px-3 py-1 font-heading text-xs font-bold text-white">{{ $zip }}</span>
                                @endforeach
                            </div>
                        </div>

                        <div class="flex flex-1 flex-col p-6 sm:p-8">
                            <span class="font-heading text-xs font-extrabold uppercase tracking-widest text-brand-crimson">Local Painting Crew</span>
                            <h2 class="mt-2 font-heading text-2xl font-black text-brand-navy">
                                <a href="{{ route('areas.show', $slug) }}" class="transition hover:text-brand-crimson">{{ $area['full_name'] }}</a>
                            </h2>
                            <p class="mt-3 flex-1 text-sm leading-relaxed text-brand-body">
                                {{ $area['localized_copy'] }}
                            </p>

                            <div class="mt-5 flex flex-wrap gap-1.5">
                                @foreach($area['neighborhoods'] as $hood)
                                    <span class="rounded-full bg-brand-gray-soft px-3 py-1 text-xs font-medium text-brand-navy">{{ $hood }}</span>
                                @endforeach
                            </div>

                            <div class="mt-6 flex flex-wrap items-center justify-between gap-3 border-t border-slate-100 pt-5">
                                <a href="{{ route('areas.show', $slug) }}" class="btn-navy py-2.5 text-xs">
                                    View {{ $area['name'] }} Page &rarr;
                                </a>
                                <button type="button" @click="$dispatch('open-quote-modal')" class="text-xs font-extrabold uppercase tracking-wider text-brand-crimson hover:underline">
                                    Free Estimate
                                </button>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Map & Full Coverage Strip --}}
    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-5">
                <span class="section-eyebrow">Don&rsquo;t See Your Neighborhood?</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy">
                    We Paint Homes Across All of Greater San Antonio
                </h2>
                <p class="mt-4 text-sm leading-relaxed text-brand-body sm:text-base">
                    In addition to Stone Oak, Alamo Heights, Helotes, and Boerne, our crews frequently serve Shavano Park, Castle Hills, The Dominion, Leon Valley, Schertz, Cibolo, New Braunfels, and central San Antonio.
                </p>
                <div class="mt-6 flex flex-wrap gap-3">
                    <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary">
                        Check Availability
                    </button>
                    <a href="tel:{{ $site['phone_e164'] }}" class="btn-outline-navy">
                        Call {{ $site['phone_display'] }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-7">
                <div class="overflow-hidden rounded-3xl border border-slate-200 shadow-card">
                    <iframe
                        title="Contreras Painting Services — Greater San Antonio Service Area Map"
                        src="https://maps.google.com/maps?q=San+Antonio,+TX&t=&z=10&ie=UTF8&iwloc=&output=embed"
                        class="h-[360px] w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
