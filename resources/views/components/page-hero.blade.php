@props([
    'eyebrow' => 'Contreras Painting Services • San Antonio, TX',
    'title',
    'subtitle' => '',
    'breadcrumbs' => [],
    'serviceForModal' => '',
])

<section class="stucco-dark-bg relative overflow-hidden py-14 text-white sm:py-20">
    {{-- Subtle Brand Accent Glow --}}
    <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-brand-crimson/20 blur-3xl"></div>
    <div class="pointer-events-none absolute -bottom-24 left-10 h-64 w-64 rounded-full bg-brand-blue/30 blur-3xl"></div>

    <div class="relative mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        @if(!empty($breadcrumbs))
            <nav aria-label="Breadcrumb" class="mb-5 flex flex-wrap items-center gap-2 text-xs font-medium text-slate-300">
                @foreach($breadcrumbs as $index => $crumb)
                    @if($index > 0)
                        <span class="text-white/30">/</span>
                    @endif
                    @if($loop->last)
                        <span class="font-semibold text-white">{{ $crumb['name'] }}</span>
                    @else
                        <a href="{{ $crumb['url'] }}" class="transition hover:text-white">{{ $crumb['name'] }}</a>
                    @endif
                @endforeach
            </nav>
        @endif

        <div class="max-w-3xl">
            <p class="inline-flex items-center gap-2 rounded-full border border-white/20 bg-white/10 px-4 py-1.5 font-heading text-xs font-bold uppercase tracking-widest text-white">
                <span class="h-2 w-2 rounded-full bg-brand-crimson"></span>
                <span>{{ $eyebrow }}</span>
            </p>
            <h1 class="mt-4 font-heading text-3xl font-black leading-tight text-white sm:text-4xl lg:text-5xl">
                {{ $title }}
            </h1>
            @if($subtitle)
                <p class="mt-4 text-base leading-relaxed text-slate-200 sm:text-lg">
                    {{ $subtitle }}
                </p>
            @endif

            <div class="mt-7 flex flex-wrap items-center gap-3">
                <button
                    type="button"
                    @click="$dispatch('open-quote-modal', { service: @js($serviceForModal) })"
                    class="btn-primary"
                >
                    <span>Get My Free Estimate</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                </button>
                <a href="tel:{{ $site['phone_e164'] }}" class="btn-outline-light">
                    Call {{ $site['phone_display'] }}
                </a>
            </div>
        </div>
    </div>
</section>
