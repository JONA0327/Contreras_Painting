@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="Residential Painting Specialists • San Antonio, TX"
        title="Professional Painting & Finishing Services in San Antonio"
        subtitle="Whether you are refreshing a single room, updating kitchen cabinets, or protecting your home’s entire exterior, our experienced crew handles every step of preparation and application."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Expanded 5 Services Grid --}}
    <section class="bg-brand-gray-soft py-16 sm:py-24">
        <div class="mx-auto max-w-7xl space-y-10 px-4 sm:px-6 lg:px-8">
            @foreach($services as $slug => $service)
                <article class="overflow-hidden rounded-3xl border border-slate-200/80 bg-white shadow-card">
                    <div class="grid grid-cols-1 items-stretch lg:grid-cols-12">
                        <div class="relative min-h-[260px] lg:col-span-5 {{ $loop->even ? 'lg:order-2' : '' }}">
                            <img
                                src="{{ asset($service['image']) }}"
                                alt="{{ $service['name'] }} in San Antonio, TX"
                                class="h-full w-full object-cover"
                                loading="lazy"
                            >
                            <span class="absolute left-5 top-5 rounded-full bg-brand-navy/90 px-3.5 py-1 font-heading text-xs font-extrabold uppercase tracking-wider text-white">
                                Service {{ $service['number'] }}
                            </span>
                        </div>

                        <div class="flex flex-col justify-between p-6 sm:p-10 lg:col-span-7 {{ $loop->even ? 'lg:order-1' : '' }}">
                            <div>
                                <div class="flex items-center gap-3">
                                    <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                                        <x-service-icon :name="$service['icon']" class="h-5 w-5" />
                                    </div>
                                    <span class="font-heading text-xs font-extrabold uppercase tracking-widest text-brand-crimson">San Antonio, TX</span>
                                </div>

                                <h2 class="mt-4 font-heading text-2xl font-black text-brand-navy sm:text-3xl">
                                    <a href="{{ route('services.show', $slug) }}" class="transition hover:text-brand-crimson">
                                        {{ $service['name'] }}
                                    </a>
                                </h2>

                                <p class="mt-3 text-base leading-relaxed text-brand-body">
                                    {{ $service['subtitle'] }} {{ $service['card_summary'] }}
                                </p>

                                <ul class="mt-5 grid grid-cols-1 gap-2.5 sm:grid-cols-2">
                                    @foreach($service['benefits'] as $benefit)
                                        <li class="flex items-start gap-2.5 text-sm text-brand-navy">
                                            <svg class="mt-0.5 h-4 w-4 shrink-0 text-brand-crimson" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                            <span>{{ $benefit }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>

                            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-slate-100 pt-6">
                                <a href="{{ route('services.show', $slug) }}" class="btn-navy">
                                    Explore {{ $service['short_name'] }} &rarr;
                                </a>
                                <button
                                    type="button"
                                    @click="$dispatch('open-quote-modal', { service: @js($service['quote_value']) })"
                                    class="btn-primary"
                                >
                                    Get Free Quote
                                </button>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- Bottom Guarantee CTA --}}
    <section class="bg-white py-16">
        <div class="mx-auto max-w-5xl px-4 text-center sm:px-6 lg:px-8">
            <span class="section-eyebrow">Risk-Free Craftsmanship</span>
            <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                $0 Money Up Front on Every Painting Project
            </h2>
            <p class="mx-auto mt-4 max-w-2xl text-base text-brand-body">
                Not sure which finish, stain, or prep work your home needs? Call or text photos to <strong class="text-brand-navy">{{ $site['phone_display'] }}</strong> for honest advice from a local San Antonio team with 20+ years of experience.
            </p>
            <div class="mt-7 flex flex-wrap justify-center gap-3">
                <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary">
                    Request My Free Estimate
                </button>
                <a href="{{ route('contact') }}" class="btn-outline-navy">
                    Go to Contact Page
                </a>
            </div>
        </div>
    </section>
@endsection
