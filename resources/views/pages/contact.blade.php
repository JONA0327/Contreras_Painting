@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="Free On-Site & Photo Estimates • $0 Money Upfront"
        title="Get Your Fast, Free Painting Estimate"
        subtitle="Tell us about your project below, or text photos of your walls, cabinets, or exterior to (210) 980-8638 for a rapid response."
        :breadcrumbs="$breadcrumbs"
    />

    <section class="bg-brand-gray-soft py-16 sm:py-24">
        <div class="mx-auto grid max-w-7xl grid-cols-1 items-start gap-10 px-4 sm:px-6 lg:grid-cols-12 lg:px-8">
            {{-- Columna Izquierda: Formulario Laravel --}}
            <div class="lg:col-span-7">
                <x-quote-form
                    title="Request Your On-Site or Virtual Quote"
                    subtitle="Upload photos for a faster estimate — we will follow up promptly with clear, itemized pricing."
                />
            </div>

            {{-- Columna Derecha: Contacto Directo + Mapa --}}
            <div class="space-y-6 lg:col-span-5">
                <div class="rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8">
                    <span class="section-eyebrow">Direct Contact</span>
                    <h2 class="mt-2 font-heading text-2xl font-black text-brand-navy">
                        Talk Directly With Our San Antonio Team
                    </h2>

                    <div class="mt-6 space-y-5">
                        <div class="flex items-start gap-4">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson text-white">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Call or Text Anytime</p>
                                <a href="tel:{{ $site['phone_e164'] }}" class="font-heading text-2xl font-black text-brand-navy transition hover:text-brand-crimson">
                                    {{ $site['phone_display'] }}
                                </a>
                                <div class="mt-2 flex flex-wrap gap-2">
                                    <a href="tel:{{ $site['phone_e164'] }}" class="rounded-full bg-brand-navy px-3.5 py-1 text-xs font-bold text-white hover:bg-brand-blue">Call Now</a>
                                    <a href="sms:{{ $site['phone_e164'] }}" class="rounded-full bg-brand-crimson-light px-3.5 py-1 text-xs font-bold text-brand-crimson hover:bg-brand-crimson hover:text-white">Text Photos (SMS)</a>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 border-t border-slate-100 pt-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-blue-light text-brand-blue">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" /></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Email</p>
                                <a href="mailto:{{ $site['email'] }}" class="font-heading text-base font-bold text-brand-navy transition hover:text-brand-crimson">
                                    {{ $site['email'] }}
                                </a>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 border-t border-slate-100 pt-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-blue-light text-brand-blue">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Service Area</p>
                                <p class="text-sm font-semibold text-brand-navy">
                                    San Antonio, Stone Oak, Alamo Heights, Helotes, Boerne &amp; Bexar County
                                </p>
                            </div>
                        </div>

                        <div class="flex items-start gap-4 border-t border-slate-100 pt-5">
                            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-brand-crimson-light text-brand-crimson">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <div>
                                <p class="text-xs font-bold uppercase tracking-wider text-slate-400">Business Hours</p>
                                <p class="text-sm font-semibold text-brand-navy">{{ $site['hours_long'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Embedded Google Map Centered on Greater San Antonio --}}
                <div class="overflow-hidden rounded-3xl border border-slate-200 bg-white shadow-card">
                    <iframe
                        title="Contreras Painting Services — San Antonio, TX Metro Service Map"
                        src="https://maps.google.com/maps?q=San+Antonio,+TX&t=&z=10&ie=UTF8&iwloc=&output=embed"
                        class="h-[320px] w-full border-0"
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    ></iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
