@props([
    'beforeImage',
    'afterImage',
    'title',
    'location' => '',
    'summary' => '',
    'categoryLabel' => '',
])

<div class="card-surface overflow-hidden">
    <div
        x-data="beforeAfterSlider()"
        x-ref="container"
        @mousedown="startDrag($event)"
        @mousemove.window="onMove($event)"
        @mouseup.window="stopDrag()"
        @touchstart.passive="startDrag($event)"
        @touchmove.window.passive="onMove($event)"
        @touchend.window="stopDrag()"
        class="relative aspect-[4/3] w-full select-none overflow-hidden bg-slate-900 cursor-ew-resize"
    >
        {{-- AFTER Image (Full Base Layer) --}}
        <img
            src="{{ asset($afterImage) }}"
            alt="After — {{ $title }}"
            class="pointer-events-none h-full w-full object-cover"
            loading="lazy"
        >

        {{-- BEFORE Image (Clipped Overlay) --}}
        <div
            class="pointer-events-none absolute inset-0 overflow-hidden"
            :style="`clip-path: inset(0 ${100 - position}% 0 0)`"
        >
            <img
                src="{{ asset($beforeImage) }}"
                alt="Before — {{ $title }}"
                class="h-full w-full object-cover"
                loading="lazy"
            >
        </div>

        {{-- Labels --}}
        <span class="pointer-events-none absolute left-4 top-4 rounded-full bg-brand-navy/90 px-3.5 py-1 font-heading text-xs font-extrabold uppercase tracking-wider text-white shadow">
            Before
        </span>
        <span class="pointer-events-none absolute right-4 top-4 rounded-full bg-brand-crimson/95 px-3.5 py-1 font-heading text-xs font-extrabold uppercase tracking-wider text-white shadow">
            After
        </span>

        {{-- Vertical Handle Bar --}}
        <div
            class="pointer-events-none absolute inset-y-0 z-10 w-1 bg-white shadow-[0_0_12px_rgba(0,0,0,0.45)]"
            :style="`left: ${position}%`"
        >
            <div class="absolute left-1/2 top-1/2 flex h-11 w-11 -translate-x-1/2 -translate-y-1/2 items-center justify-center rounded-full border-2 border-white bg-brand-crimson text-white shadow-xl">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 9l-3 3 3 3m8-6l3 3-3 3" />
                </svg>
            </div>
        </div>

        {{-- Accessible Range Fallback for Keyboard Users --}}
        <input
            type="range"
            min="4"
            max="96"
            x-model="position"
            aria-label="Compare before and after for {{ $title }}"
            class="sr-only"
        >
    </div>

    <div class="p-6">
        <div class="mb-2 flex flex-wrap items-center justify-between gap-2">
            @if($categoryLabel)
                <span class="rounded-full bg-brand-crimson-light px-3 py-1 font-heading text-xs font-extrabold uppercase tracking-wider text-brand-crimson">
                    {{ $categoryLabel }}
                </span>
            @endif
            @if($location)
                <span class="text-xs font-semibold text-slate-500">{{ $location }}</span>
            @endif
        </div>
        <h3 class="font-heading text-xl font-extrabold text-brand-navy">{{ $title }}</h3>
        @if($summary)
            <p class="mt-2 text-sm leading-relaxed text-brand-body">{{ $summary }}</p>
        @endif
        <p class="mt-3 text-xs font-semibold text-brand-blue">Drag the slider left or right to compare Before &amp; After</p>
    </div>
</div>
