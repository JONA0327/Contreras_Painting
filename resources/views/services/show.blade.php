@extends('layouts.app')

@push('head-schemas')
    <x-schema-faq :faqs="$service['faqs']" />
@endpush

@section('content')
    <x-page-hero
        eyebrow="San Antonio Residential Specialists • $0 Money Upfront"
        :title="$service['h1']"
        :subtitle="$service['subtitle']"
        :breadcrumbs="$breadcrumbs"
        :service-for-modal="$service['quote_value']"
    />

    {{-- Section 1: Problem / Expertise + Featured Photo --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <span class="section-eyebrow">Built For San Antonio Homes</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    {{ $service['section_1_heading'] }}
                </h2>
                <p class="mt-5 text-base leading-relaxed text-brand-body sm:text-lg">
                    {{ $service['section_1_copy'] }}
                </p>
                <p class="mt-4 text-base leading-relaxed text-brand-body">
                    {{ $service['section_1_extra'] }}
                </p>

                <div class="mt-8 rounded-2xl border-l-4 border-brand-crimson bg-brand-gray-soft p-5">
                    <p class="font-heading text-sm font-extrabold uppercase tracking-wider text-brand-crimson">Our Zero-Deposit Guarantee</p>
                    <p class="mt-1 text-sm text-brand-navy">
                        You pay <strong>$0 upfront</strong> on {{ strtolower($service['name']) }}. We inspect every inch with you during the final walkthrough before collecting payment.
                    </p>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-3xl border border-slate-200 shadow-card">
                    <img
                        src="{{ asset($service['hero_image']) }}"
                        alt="{{ $service['h1'] }}"
                        class="aspect-[4/3] w-full object-cover"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- Section 2: Checklist & Benefits + Inline Quote Form --}}
    <section class="bg-brand-gray-soft py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="space-y-8 lg:col-span-6">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                    <span class="section-eyebrow">What&rsquo;s Included</span>
                    <h2 class="mt-3 font-heading text-2xl font-black text-brand-navy sm:text-3xl">
                        {{ $service['section_2_heading'] }}
                    </h2>

                    <ul class="mt-6 space-y-4">
                        @foreach($service['checklist'] as $item)
                            <li class="flex items-start gap-3.5">
                                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-brand-crimson text-xs font-bold text-white">&check;</span>
                                <span class="text-sm leading-relaxed text-brand-navy sm:text-base">{{ $item }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>

                {{-- Service Benefits --}}
                <div class="rounded-3xl border border-slate-200/80 bg-brand-navy p-6 text-white shadow-card sm:p-8">
                    <h3 class="font-heading text-xl font-extrabold text-white">Why Homeowners Trust Our Crew</h3>
                    <ul class="mt-4 space-y-3 text-sm text-slate-200">
                        @foreach($service['benefits'] as $benefit)
                            <li class="flex items-start gap-3">
                                <svg class="mt-0.5 h-5 w-5 shrink-0 text-brand-crimson" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" /></svg>
                                <span>{{ $benefit }}</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

            {{-- Pre-selected Quote Form --}}
            <div class="lg:col-span-6">
                <x-quote-form
                    :title="'Get a Free ' . $service['short_name'] . ' Estimate'"
                    subtitle="Upload photos of your space for an even faster quote — $0 money upfront."
                    :default-service="$service['quote_value']"
                />
            </div>
        </div>
    </section>

    {{-- Section 3: Service-Specific FAQs (Backed by FAQPage JSON-LD) --}}
    @if(!empty($service['faqs']))
        <section class="bg-white py-16 sm:py-20">
            <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
                <div class="text-center">
                    <span class="section-eyebrow">Common Questions</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy">
                        {{ $service['name'] }} FAQs
                    </h2>
                </div>

                <div class="mt-10 space-y-4" x-data="{ openFaq: 0 }">
                    @foreach($service['faqs'] as $index => $faq)
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-brand-gray-soft/50">
                            <button
                                type="button"
                                @click="openFaq = openFaq === {{ $index }} ? null : {{ $index }}"
                                class="flex w-full items-center justify-between gap-4 px-6 py-5 text-left font-heading text-base font-extrabold text-brand-navy transition hover:text-brand-crimson"
                            >
                                <span>{{ $faq['question'] }}</span>
                                <svg class="h-5 w-5 shrink-0 text-brand-crimson transition-transform" :class="{ 'rotate-180': openFaq === {{ $index }} }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div x-show="openFaq === {{ $index }}" x-cloak class="border-t border-slate-200/70 bg-white px-6 py-4 text-sm leading-relaxed text-brand-body">
                                {{ $faq['answer'] }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Related Services & Areas Internal Linking --}}
    <section class="bg-brand-gray/45 py-16">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <h2 class="font-heading text-2xl font-black text-brand-navy">Explore Our Other Residential Services</h2>
            <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach($otherServices as $otherSlug => $other)
                    <a href="{{ route('services.show', $otherSlug) }}" class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:border-brand-crimson hover:shadow-md">
                        <span class="font-heading text-xs font-extrabold text-brand-crimson">{{ $other['number'] }}</span>
                        <h3 class="mt-1 font-heading text-base font-extrabold text-brand-navy group-hover:text-brand-crimson">{{ $other['name'] }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-xs text-brand-body">{{ $other['card_summary'] }}</p>
                    </a>
                @endforeach
            </div>

            <div class="mt-10 flex flex-wrap items-center gap-2 text-xs font-semibold text-brand-navy">
                <span class="uppercase tracking-wider text-slate-500">Serving:</span>
                @foreach($areas as $areaSlug => $area)
                    <a href="{{ route('areas.show', $areaSlug) }}" class="rounded-full bg-white px-3.5 py-1.5 shadow-sm transition hover:bg-brand-navy hover:text-white">
                        {{ $area['name'] }}
                    </a>
                @endforeach
            </div>
        </div>
    </section>
@endsection
