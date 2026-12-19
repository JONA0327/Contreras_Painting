@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="Verified Local Work • San Antonio, TX"
        title="Real San Antonio Projects & Homeowner Reviews"
        subtitle="See the difference proper preparation and skilled application make on homes just like yours."
        :breadcrumbs="$breadcrumbs"
    />

    {{-- Interactive Before / After Transformations --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-4 md:flex-row md:items-end">
                <div class="max-w-2xl">
                    <span class="section-eyebrow">Interactive Before &amp; After</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                        Drag to See the Transformation
                    </h2>
                    <p class="mt-3 text-base text-brand-body">
                        Slide the handle across our featured San Antonio exterior and kitchen cabinet transformations.
                    </p>
                </div>
                <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary shrink-0">
                    Request a Similar Result
                </button>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-8 lg:grid-cols-2">
                @foreach($reviewsData['before_after_projects'] as $project)
                    <x-before-after-slider
                        :before-image="$project['before_image']"
                        :after-image="$project['after_image']"
                        :title="$project['title']"
                        :location="$project['location']"
                        :summary="$project['summary']"
                        :category-label="$project['category_label']"
                    />
                @endforeach
            </div>
        </div>
    </section>

    {{-- Filterable Project Gallery --}}
    <section class="bg-brand-gray/55 py-16 sm:py-24" x-data="{ activeCategory: 'all' }">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col items-start justify-between gap-6 lg:flex-row lg:items-end">
                <div>
                    <span class="section-eyebrow">Project Portfolio</span>
                    <h2 class="mt-3 font-heading text-3xl font-black text-brand-navy sm:text-4xl">
                        Recent Greater San Antonio Projects
                    </h2>
                </div>

                {{-- Category Filter Pills --}}
                <div class="flex flex-wrap gap-2" role="tablist" aria-label="Filter projects by category">
                    @php
                        $filters = [
                            'all' => 'All Projects',
                            'exterior' => 'Exterior',
                            'interior' => 'Interior',
                            'cabinets' => 'Cabinets',
                            'decks-fences' => 'Decks & Fences',
                        ];
                    @endphp
                    @foreach($filters as $key => $label)
                        <button
                            type="button"
                            @click="activeCategory = '{{ $key }}'"
                            :class="activeCategory === '{{ $key }}' ? 'bg-brand-crimson text-white shadow-md' : 'bg-white text-brand-navy hover:bg-brand-navy hover:text-white'"
                            class="rounded-full px-5 py-2.5 font-heading text-xs font-extrabold uppercase tracking-wider transition"
                        >
                            {{ $label }}
                        </button>
                    @endforeach
                </div>
            </div>

            <div class="mt-10 grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($reviewsData['gallery_projects'] as $item)
                    <article
                        x-show="activeCategory === 'all' || activeCategory === '{{ $item['category'] }}'"
                        x-transition:enter="transition ease-out duration-200"
                        x-transition:enter-start="opacity-0 scale-95"
                        x-transition:enter-end="opacity-100 scale-100"
                        class="card-surface overflow-hidden"
                    >
                        <div class="relative aspect-[4/3] overflow-hidden bg-slate-200">
                            <img
                                src="{{ asset($item['image']) }}"
                                alt="{{ $item['title'] }} — {{ $item['location'] }}"
                                class="h-full w-full object-cover transition duration-500 hover:scale-105"
                                loading="lazy"
                            >
                            <span class="absolute left-4 top-4 rounded-full bg-brand-navy/90 px-3 py-1 font-heading text-[11px] font-extrabold uppercase tracking-wider text-white">
                                {{ $item['category_label'] }}
                            </span>
                        </div>
                        <div class="p-6">
                            <p class="text-xs font-bold uppercase tracking-wider text-brand-crimson">{{ $item['location'] }}</p>
                            <h3 class="mt-1.5 font-heading text-lg font-extrabold text-brand-navy">{{ $item['title'] }}</h3>
                            <p class="mt-2 text-sm leading-relaxed text-brand-body">{{ $item['description'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Google Business Profile Reviews Widget --}}
    <section class="bg-white py-16 sm:py-24">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            {{-- Google Rating Summary Header --}}
            <div class="stucco-dark-bg mb-12 flex flex-col items-start justify-between gap-6 rounded-3xl p-8 text-white shadow-xl md:flex-row md:items-center">
                <div class="flex items-center gap-5">
                    <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-white font-heading text-2xl font-black text-brand-navy shadow-md">
                        {{ $reviewsData['rating_summary']['score'] }}
                    </div>
                    <div>
                        <div class="flex items-center gap-1 text-amber-400">
                            @for($i = 0; $i < 5; $i++)
                                <svg class="h-5 w-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                            @endfor
                        </div>
                        <h2 class="mt-1 font-heading text-2xl font-black text-white">
                            Google Business Profile Reviews
                        </h2>
                        <p class="text-sm text-slate-300">
                            Trusted by homeowners across San Antonio, Stone Oak, Alamo Heights, Helotes &amp; Boerne
                        </p>
                    </div>
                </div>

                <a
                    href="{{ $site['google_review_url'] }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-primary shrink-0"
                >
                    <span>Leave Us a Google Review</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14" /></svg>
                </a>
            </div>

            {{-- Reviews Cards Grid --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach($reviewsData['reviews'] as $review)
                    <article class="flex flex-col justify-between rounded-3xl border border-slate-200/80 bg-brand-gray-soft/60 p-6 shadow-sm">
                        <div>
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-0.5 text-amber-400">
                                    @for($i = 0; $i < $review['rating']; $i++)
                                        <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    @endfor
                                </div>
                                <span class="text-xs font-medium text-slate-400">{{ $review['date'] }}</span>
                            </div>
                            <p class="mt-4 text-sm leading-relaxed text-brand-navy">
                                &ldquo;{{ $review['text'] }}&rdquo;
                            </p>
                        </div>

                        <div class="mt-6 border-t border-slate-200/80 pt-4">
                            <p class="font-heading text-sm font-extrabold text-brand-navy">{{ $review['author'] }}</p>
                            <div class="mt-0.5 flex items-center justify-between text-xs">
                                <span class="font-medium text-brand-blue">{{ $review['location'] }}</span>
                                <span class="font-bold text-brand-crimson">{{ $review['service'] }}</span>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </div>
    </section>
@endsection
