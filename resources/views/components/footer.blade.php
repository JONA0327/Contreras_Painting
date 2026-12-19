<footer class="stucco-dark-bg relative text-white">
    {{-- Signature Rounded White Contact Strip (echoing the current site's visual motif) --}}
    <div class="mx-auto max-w-7xl px-4 pt-10 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 divide-y divide-slate-200 rounded-3xl bg-white p-6 text-brand-navy shadow-2xl md:grid-cols-3 md:divide-x md:divide-y-0 md:p-8">
            <div class="flex items-center gap-4 pb-4 md:pb-0 md:pr-6">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Call or Text Photos</p>
                    <a href="tel:{{ $site['phone_e164'] }}" class="font-heading text-lg font-extrabold text-brand-navy transition hover:text-brand-crimson">
                        {{ $site['phone_display'] }}
                    </a>
                </div>
            </div>

            <div class="flex items-center gap-4 py-4 md:px-6 md:py-0">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-blue-light text-brand-blue">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Location</p>
                    <p class="font-heading text-base font-bold text-brand-navy">{{ $site['location_short'] }}</p>
                </div>
            </div>

            <div class="flex items-center gap-4 pt-4 md:pl-6 md:pt-0">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Business Hours</p>
                    <p class="font-heading text-base font-bold text-brand-navy">{{ $site['hours_display'] }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- 4-Column Main Footer --}}
    <div class="mx-auto max-w-7xl px-4 pb-12 pt-14 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 gap-10 md:grid-cols-2 lg:grid-cols-4">
            {{-- Columna 1: Marca --}}
            <div class="space-y-4">
                <a href="{{ route('home') }}" class="inline-block">
                    <img
                        src="{{ asset('images/logo-contreras-painting.png') }}"
                        alt="Contreras Painting Services"
                        class="logo-white-filter h-12 w-auto object-contain"
                        loading="lazy"
                        width="210"
                        height="48"
                    >
                </a>
                <p class="text-sm leading-relaxed text-slate-300">
                    {{ $site['footer_description'] }}
                </p>
                <div class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white">
                    <span class="h-2 w-2 rounded-full bg-brand-crimson"></span>
                    <span>$0 Money Up Front Guarantee</span>
                </div>
            </div>

            {{-- Columna 2: Services --}}
            <div>
                <h3 class="mb-4 font-heading text-base font-extrabold uppercase tracking-wider text-white">Services</h3>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    @foreach($navServices as $slug => $svc)
                        <li>
                            <a href="{{ route('services.show', $slug) }}" class="inline-flex items-center gap-2 transition hover:text-white">
                                <span class="text-brand-crimson">&rsaquo;</span>
                                <span>{{ $svc['name'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Columna 3: Service Areas --}}
            <div>
                <h3 class="mb-4 font-heading text-base font-extrabold uppercase tracking-wider text-white">Service Areas</h3>
                <ul class="space-y-2.5 text-sm text-slate-300">
                    <li>
                        <a href="{{ route('areas.index') }}" class="inline-flex items-center gap-2 transition hover:text-white">
                            <span class="text-brand-crimson">&rsaquo;</span>
                            <span>San Antonio</span>
                        </a>
                    </li>
                    @foreach($navAreas as $slug => $area)
                        <li>
                            <a href="{{ route('areas.show', $slug) }}" class="inline-flex items-center gap-2 transition hover:text-white">
                                <span class="text-brand-crimson">&rsaquo;</span>
                                <span>{{ $area['name'] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Columna 4: Contact Info --}}
            <div>
                <h3 class="mb-4 font-heading text-base font-extrabold uppercase tracking-wider text-white">Contact Info</h3>
                <ul class="space-y-3 text-sm text-slate-300">
                    <li>
                        <span class="block text-xs uppercase tracking-wider text-slate-400">Phone</span>
                        <a href="tel:{{ $site['phone_e164'] }}" class="font-heading text-base font-bold text-white transition hover:text-brand-crimson-light">
                            {{ $site['phone_display'] }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs uppercase tracking-wider text-slate-400">Email</span>
                        <a href="mailto:{{ $site['email'] }}" class="transition hover:text-white">
                            {{ $site['email'] }}
                        </a>
                    </li>
                    <li>
                        <span class="block text-xs uppercase tracking-wider text-slate-400">Location</span>
                        <span>{{ $site['location_short'] }}</span>
                    </li>
                    <li>
                        <span class="block text-xs uppercase tracking-wider text-slate-400">Hours</span>
                        <span>{{ $site['hours_display'] }}</span>
                    </li>
                </ul>
                <div class="mt-5">
                    <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary w-full py-2.5 text-xs">
                        Get a Free Estimate
                    </button>
                </div>
            </div>
        </div>
    </div>

    {{-- Sub-footer --}}
    <div class="border-t border-white/15 bg-brand-navy-deep/80">
        <div class="mx-auto flex max-w-7xl flex-col items-center justify-between gap-3 px-4 py-5 text-xs text-slate-400 sm:flex-row sm:px-6 lg:px-8">
            <p>&copy; {{ date('Y') }} Contreras Painting Services. All Rights Reserved.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('privacy') }}" class="transition hover:text-white">Privacy Policy</a>
                <span class="text-white/20">|</span>
                <a href="{{ route('sitemap') }}" class="transition hover:text-white">Sitemap</a>
            </div>
        </div>
    </div>
</footer>
