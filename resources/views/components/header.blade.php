<header x-data="{ mobileOpen: false, servicesOpen: false, areasOpen: false }" class="sticky top-0 z-40 w-full bg-white/95 shadow-sm backdrop-blur-md">
    {{-- Top Dark Navy Announcement Bar --}}
    <div class="bg-brand-navy text-white">
        <div class="mx-auto flex max-w-7xl flex-wrap items-center justify-between gap-x-4 gap-y-1 px-4 py-2 text-xs sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center gap-x-3 gap-y-1 font-medium text-slate-200">
                <span class="inline-flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-brand-crimson"></span>
                    Serving Greater San Antonio Since 2003
                </span>
                <span class="hidden text-white/30 sm:inline">|</span>
                <span class="font-semibold text-white">$0 Down — Pay When 100% Satisfied</span>
            </div>
            <div class="flex items-center gap-4">
                <a href="tel:{{ $site['phone_e164'] }}" class="inline-flex items-center gap-1.5 font-heading font-bold text-white transition hover:text-brand-crimson-light">
                    <svg class="h-3.5 w-3.5 text-brand-crimson" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                    <span>Call/Text: {{ $site['phone_display'] }}</span>
                </a>
            </div>
        </div>
    </div>

    {{-- Main Navigation Bar --}}
    <div class="border-b border-slate-200/80">
        <div class="mx-auto flex max-w-7xl items-center justify-between px-4 py-3 sm:px-6 lg:px-8">
            {{-- Brand Logo --}}
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2 focus:outline-none">
                <img
                    src="{{ asset('images/logo-contreras-painting.png') }}"
                    alt="Contreras Painting LLC — Specialists in Residential Repainting in San Antonio, TX"
                    class="h-12 w-auto object-contain sm:h-14"
                    width="220"
                    height="56"
                >
            </a>

            {{-- Desktop Menu --}}
            <nav class="hidden items-center gap-1 lg:flex" aria-label="Main navigation">
                <a href="{{ route('home') }}" class="rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('home') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}">
                    Home
                </a>

                {{-- Services Dropdown --}}
                <div class="relative" @mouseenter="servicesOpen = true" @mouseleave="servicesOpen = false">
                    <a
                        href="{{ route('services.index') }}"
                        class="inline-flex items-center gap-1 rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('services.*') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}"
                    >
                        <span>Services</span>
                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': servicesOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </a>
                    <div
                        x-show="servicesOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-0 top-full w-72 pt-2"
                    >
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                            <a href="{{ route('services.index') }}" class="mb-1 flex items-center justify-between rounded-xl bg-brand-gray-soft px-3.5 py-2.5 font-heading text-xs font-extrabold uppercase tracking-wider text-brand-navy transition hover:bg-brand-crimson hover:text-white">
                                <span>All Painting Services</span>
                                <span>&rarr;</span>
                            </a>
                            @foreach($navServices as $slug => $svc)
                                <a href="{{ route('services.show', $slug) }}" class="flex items-center gap-3 rounded-xl px-3.5 py-2.5 text-sm font-medium text-brand-navy transition hover:bg-brand-blue-light hover:text-brand-crimson">
                                    <span class="font-heading text-xs font-extrabold text-brand-crimson">{{ $svc['number'] }}</span>
                                    <span>{{ $svc['name'] }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                {{-- Service Areas Dropdown --}}
                <div class="relative" @mouseenter="areasOpen = true" @mouseleave="areasOpen = false">
                    <a
                        href="{{ route('areas.index') }}"
                        class="inline-flex items-center gap-1 rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('areas.*') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}"
                    >
                        <span>Service Areas</span>
                        <svg class="h-4 w-4 transition-transform" :class="{ 'rotate-180': areasOpen }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                    </a>
                    <div
                        x-show="areasOpen"
                        x-cloak
                        x-transition:enter="transition ease-out duration-150"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition ease-in duration-100"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute left-0 top-full w-64 pt-2"
                    >
                        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                            <a href="{{ route('areas.index') }}" class="mb-1 flex items-center justify-between rounded-xl bg-brand-gray-soft px-3.5 py-2.5 font-heading text-xs font-extrabold uppercase tracking-wider text-brand-navy transition hover:bg-brand-crimson hover:text-white">
                                <span>Greater San Antonio Hub</span>
                                <span>&rarr;</span>
                            </a>
                            @foreach($navAreas as $slug => $area)
                                <a href="{{ route('areas.show', $slug) }}" class="flex items-center justify-between rounded-xl px-3.5 py-2.5 text-sm font-medium text-brand-navy transition hover:bg-brand-blue-light hover:text-brand-crimson">
                                    <span>{{ $area['name'] }}</span>
                                    <span class="text-xs text-slate-400">{{ $area['zip_codes'][0] ?? 'TX' }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>

                <a href="{{ route('reviews') }}" class="rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('reviews') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}">
                    Reviews &amp; Gallery
                </a>

                <a href="{{ route('about') }}" class="rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('about') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}">
                    About
                </a>

                <a href="{{ route('contact') }}" class="rounded-full px-3.5 py-2 font-heading text-sm font-bold transition {{ request()->routeIs('contact') ? 'bg-brand-blue-light text-brand-navy' : 'text-brand-navy hover:text-brand-crimson' }}">
                    Contact
                </a>
            </nav>

            {{-- Desktop CTA & Mobile Menu Toggle --}}
            <div class="flex items-center gap-3">
                <button
                    type="button"
                    @click="$dispatch('open-quote-modal')"
                    class="btn-primary hidden sm:inline-flex"
                >
                    <span>Get a Free Estimate</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </button>

                <button
                    type="button"
                    @click="mobileOpen = !mobileOpen"
                    class="inline-flex h-11 w-11 items-center justify-center rounded-full bg-brand-crimson text-white shadow-md transition hover:bg-brand-crimson-dark lg:hidden"
                    :aria-expanded="mobileOpen"
                    aria-label="Toggle navigation menu"
                >
                    <svg x-show="!mobileOpen" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" /></svg>
                    <svg x-show="mobileOpen" x-cloak class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile Slide-Down Drawer --}}
    <div
        x-show="mobileOpen"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 -translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 -translate-y-2"
        class="border-b border-slate-200 bg-white px-4 pb-6 pt-3 shadow-xl lg:hidden"
    >
        <div class="space-y-1">
            <a href="{{ route('home') }}" class="block rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">Home</a>

            <div x-data="{ open: false }">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">
                    <span>Services</span>
                    <svg class="h-5 w-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('services.index') }}" class="block rounded-lg px-3 py-2 text-sm font-bold text-brand-crimson">View All Services</a>
                    @foreach($navServices as $slug => $svc)
                        <a href="{{ route('services.show', $slug) }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-brand-navy hover:bg-brand-blue-light">{{ $svc['name'] }}</a>
                    @endforeach
                </div>
            </div>

            <div x-data="{ open: false }">
                <button type="button" @click="open = !open" class="flex w-full items-center justify-between rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">
                    <span>Service Areas</span>
                    <svg class="h-5 w-5 transition-transform" :class="{ 'rotate-180': open }" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7" /></svg>
                </button>
                <div x-show="open" x-cloak class="mt-1 space-y-1 pl-4">
                    <a href="{{ route('areas.index') }}" class="block rounded-lg px-3 py-2 text-sm font-bold text-brand-crimson">Greater San Antonio</a>
                    @foreach($navAreas as $slug => $area)
                        <a href="{{ route('areas.show', $slug) }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-brand-navy hover:bg-brand-blue-light">{{ $area['name'] }}</a>
                    @endforeach
                </div>
            </div>

            <a href="{{ route('reviews') }}" class="block rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">Reviews &amp; Gallery</a>
            <a href="{{ route('about') }}" class="block rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">About</a>
            <a href="{{ route('contact') }}" class="block rounded-xl px-4 py-2.5 font-heading text-base font-bold text-brand-navy hover:bg-brand-gray-soft">Contact</a>
        </div>

        <div class="mt-4 grid grid-cols-1 gap-2 border-t border-slate-100 pt-4">
            <button type="button" @click="mobileOpen = false; $dispatch('open-quote-modal')" class="btn-primary w-full">
                Get a Free Estimate
            </button>
            <a href="tel:{{ $site['phone_e164'] }}" class="btn-navy w-full">
                Call {{ $site['phone_display'] }}
            </a>
        </div>
    </div>
</header>
