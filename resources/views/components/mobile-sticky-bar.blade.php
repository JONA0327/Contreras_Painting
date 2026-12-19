{{-- Sticky Mobile Conversion Bar (Call Now | Text Photos / SMS | Free Quote) --}}
<div class="fixed inset-x-0 bottom-0 z-50 border-t border-slate-200 bg-white/95 px-2 py-2 shadow-[0_-6px_24px_rgba(16,24,64,0.14)] backdrop-blur-md md:hidden">
    <div class="grid grid-cols-3 gap-2">
        <a
            href="tel:{{ $site['phone_e164'] }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl bg-brand-navy px-2 py-2 text-center text-white transition active:scale-95"
        >
            <svg class="h-4 w-4 text-brand-crimson-light" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>
            <span class="font-heading text-[11px] font-extrabold uppercase tracking-wide">Call Now</span>
        </a>

        <a
            href="sms:{{ $site['phone_e164'] }}"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl bg-brand-blue px-2 py-2 text-center text-white transition active:scale-95"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" /><path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" /></svg>
            <span class="font-heading text-[11px] font-extrabold uppercase tracking-wide">Text Photos</span>
        </a>

        <button
            type="button"
            @click="$dispatch('open-quote-modal')"
            class="flex flex-col items-center justify-center gap-0.5 rounded-xl bg-brand-crimson px-2 py-2 text-center text-white transition active:scale-95"
        >
            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" /></svg>
            <span class="font-heading text-[11px] font-extrabold uppercase tracking-wide">Free Quote</span>
        </button>
    </div>
</div>
