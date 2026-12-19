{{-- Global Express Free Estimate Modal --}}
<div
    x-show="quoteModalOpen"
    x-cloak
    class="fixed inset-0 z-50 flex items-center justify-center overflow-y-auto bg-brand-navy-deep/75 p-4 backdrop-blur-sm"
    role="dialog"
    aria-modal="true"
    aria-label="Request a Free Painting Estimate"
>
    <div
        x-show="quoteModalOpen"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="quoteModalOpen = false"
        class="relative my-8 w-full max-w-xl overflow-hidden rounded-3xl bg-white shadow-2xl"
    >
        {{-- Modal Header --}}
        <div class="stucco-dark-bg flex items-center justify-between px-6 py-5 text-white">
            <div>
                <p class="font-heading text-xs font-extrabold uppercase tracking-widest text-brand-crimson-light">$0 Money Upfront Guarantee</p>
                <h2 class="mt-0.5 font-heading text-xl font-extrabold text-white">Get Your Free Painting Estimate</h2>
            </div>
            <button
                type="button"
                @click="quoteModalOpen = false"
                class="flex h-9 w-9 items-center justify-center rounded-full bg-white/10 text-white transition hover:bg-brand-crimson"
                aria-label="Close modal"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
            </button>
        </div>

        {{-- Modal Form Body --}}
        <div class="max-h-[78vh] overflow-y-auto p-6">
            <x-quote-form
                title=""
                subtitle="Fill out your project details below or text photos directly to (210) 980-8638."
                :ajax="true"
                :compact="true"
            />
        </div>
    </div>
</div>
