@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="San Antonio Family-Trusted Painters Since 2003"
        title="Over Two Decades of Honest Craftsmanship in San Antonio"
        subtitle="Founded in 2003, Contreras Painting Services was built on a simple belief: homeowners deserve reliable, high-quality painting without the stress of dealing with unreliable contractors."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Story + Experience Stats --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-center gap-12 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            <div class="lg:col-span-6">
                <span class="section-eyebrow">Our Story</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    Built on Accountability, Preparation &amp; Respect
                </h2>
                <p class="mt-5 text-base leading-relaxed text-brand-body sm:text-lg">
                    Founded in 2003, Contreras Painting Services was built on a simple belief: homeowners deserve reliable, high-quality painting without the stress of dealing with unreliable contractors.
                </p>
                <p class="mt-4 text-base leading-relaxed text-brand-body">
                    Over the past 20+ years across San Antonio, Stone Oak, Alamo Heights, Helotes, and Boerne, we have seen too many homeowners burned by painters who collect half upfront, rush preparation, or leave paint splatters behind. That is why we do the exact opposite: meticulous prep, premium materials, daily cleanup, and <strong class="text-brand-navy">$0 money upfront until you are 100% satisfied</strong>.
                </p>

                <div class="mt-8 grid grid-cols-3 gap-4">
                    <div class="rounded-2xl bg-brand-gray-soft p-4 text-center">
                        <p class="font-heading text-2xl font-black text-brand-crimson sm:text-3xl">2003</p>
                        <p class="mt-1 text-xs font-semibold text-brand-navy">Established</p>
                    </div>
                    <div class="rounded-2xl bg-brand-gray-soft p-4 text-center">
                        <p class="font-heading text-2xl font-black text-brand-navy sm:text-3xl">$0</p>
                        <p class="mt-1 text-xs font-semibold text-brand-navy">Money Upfront</p>
                    </div>
                    <div class="rounded-2xl bg-brand-gray-soft p-4 text-center">
                        <p class="font-heading text-2xl font-black text-brand-blue sm:text-3xl">100%</p>
                        <p class="mt-1 text-xs font-semibold text-brand-navy">Insured Crew</p>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-6">
                <div class="overflow-hidden rounded-3xl border border-slate-200 shadow-card">
                    <img
                        src="{{ asset('images/service-interior-painting.jpg') }}"
                        alt="Clean, detailed interior residential painting by Contreras Painting Services in San Antonio"
                        class="aspect-[4/3] w-full object-cover"
                        loading="lazy"
                    >
                </div>
            </div>
        </div>
    </section>

    {{-- 3 Pillars Section --}}
    <section class="bg-brand-gray-soft py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-2xl text-center">
                <span class="section-eyebrow">Our Core Values</span>
                <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                    The 3 Pillars Behind Every Brushstroke
                </h2>
            </div>

            <div class="mt-12 grid grid-cols-1 gap-8 md:grid-cols-3">
                <article class="card-surface p-8">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-crimson text-white font-heading text-xl font-black">
                        01
                    </div>
                    <h3 class="mt-6 font-heading text-2xl font-extrabold text-brand-navy">Zero Financial Risk</h3>
                    <p class="mt-3 text-sm leading-relaxed text-brand-body sm:text-base">
                        We never ask for money upfront. We fund the labor and preparation so you have complete peace of mind until the final walkthrough.
                    </p>
                </article>

                <article class="card-surface p-8">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-navy text-white font-heading text-xl font-black">
                        02
                    </div>
                    <h3 class="mt-6 font-heading text-2xl font-extrabold text-brand-navy">Respect for Your Property</h3>
                    <p class="mt-3 text-sm leading-relaxed text-brand-body sm:text-base">
                        Punctual arrivals, clear communication in English and Spanish, daily cleanup, and full insurance coverage.
                    </p>
                </article>

                <article class="card-surface p-8">
                    <div class="flex h-14 w-14 items-center justify-center rounded-2xl bg-brand-blue text-white font-heading text-xl font-black">
                        03
                    </div>
                    <h3 class="mt-6 font-heading text-2xl font-extrabold text-brand-navy">Built to Last</h3>
                    <p class="mt-3 text-sm leading-relaxed text-brand-body sm:text-base">
                        We never water down paint or skip priming. Every coat is applied to manufacturer specifications.
                    </p>
                </article>
            </div>
        </div>
    </section>

    {{-- Bottom CTA --}}
    <section class="stucco-dark-bg py-16 text-white">
        <div class="mx-auto max-w-4xl px-4 text-center sm:px-6 lg:px-8">
            <h2 class="font-heading text-3xl font-black text-white sm:text-4xl">
                Experience Stress-Free Painting in San Antonio
            </h2>
            <p class="mt-4 text-base text-slate-300">
                Serving San Antonio, Stone Oak, Alamo Heights, Helotes, Boerne, and Bexar County with honest pricing and $0 money down.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-4">
                <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary">
                    Get My Free Estimate
                </button>
                <a href="{{ route('reviews') }}" class="btn-outline-light">
                    View Before &amp; After Gallery
                </a>
            </div>
        </div>
    </section>
@endsection
