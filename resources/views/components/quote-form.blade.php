@props([
    'title' => 'Request Your Free Estimate',
    'subtitle' => 'Tell us about your project for a clear, itemized quote with $0 money upfront.',
    'defaultService' => '',
    'ajax' => false,
    'compact' => false,
])

<div
    x-data="quoteFormComponent(@js(old('service_type', $defaultService)))"
    @if($ajax)
        x-effect="if (typeof quoteModalService !== 'undefined' && quoteModalService) { serviceType = quoteModalService }"
    @endif
    class="{{ $compact ? '' : 'rounded-3xl border border-slate-200/80 bg-white p-6 shadow-card sm:p-8' }}"
>
    @if($title)
        <div class="mb-6">
            <h3 class="font-heading text-2xl font-extrabold text-brand-navy">{{ $title }}</h3>
            @if($subtitle)
                <p class="mt-1.5 text-sm text-brand-body">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    {{-- Session Flash Success (standard form submission) --}}
    @if(session('quote_success') && !$ajax)
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-900">
            <div class="flex items-start gap-3">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>{{ session('quote_success') }}</span>
            </div>
        </div>
    @endif

    {{-- AJAX Success Banner --}}
    <div x-show="successMessage" x-cloak class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 p-4 text-sm font-medium text-emerald-900">
        <div class="flex items-start gap-3">
            <svg class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            <span x-text="successMessage"></span>
        </div>
    </div>

    {{-- Validation / General Error Banner --}}
    @if($errors->any() && !$ajax)
        <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p class="font-bold">Please fix the following before submitting:</p>
            <ul class="mt-1 list-disc pl-5">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div x-show="errorMessage" x-cloak class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-800" x-text="errorMessage"></div>

    <form
        action="{{ route('lead.store') }}"
        method="POST"
        enctype="multipart/form-data"
        @if($ajax) @submit.prevent="submitAjax($event)" @endif
        class="space-y-4"
    >
        @csrf
        <input type="hidden" name="source_page" value="{{ url()->current() }}">

        {{-- Anti-spam honeypot --}}
        <div class="hidden" aria-hidden="true">
            <label>Leave this field blank</label>
            <input type="text" name="website_url" tabindex="-1" autocomplete="off">
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">Full Name *</label>
                <input type="text" name="full_name" value="{{ old('full_name') }}" required placeholder="John Smith" class="input-pill">
                <p x-show="fieldErrors.full_name" x-text="fieldErrors.full_name?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">Phone Number *</label>
                <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="(210) 555-0199" class="input-pill">
                <p x-show="fieldErrors.phone" x-text="fieldErrors.phone?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">Email Address *</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com" class="input-pill">
                <p x-show="fieldErrors.email" x-text="fieldErrors.email?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
            </div>

            <div>
                <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">ZIP Code *</label>
                <input type="text" name="zip_code" value="{{ old('zip_code') }}" required maxlength="10" placeholder="78258" class="input-pill">
                <p x-show="fieldErrors.zip_code" x-text="fieldErrors.zip_code?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
            </div>
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">Service Needed *</label>
            <select name="service_type" x-model="serviceType" required class="input-pill">
                <option value="">Select a painting service...</option>
                @foreach($site['quote_service_options'] as $option)
                    <option value="{{ $option }}" @selected(old('service_type', $defaultService) === $option)>{{ $option }}</option>
                @endforeach
            </select>
            <p x-show="fieldErrors.service_type" x-text="fieldErrors.service_type?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
        </div>

        <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">Project Description *</label>
            <textarea name="project_details" rows="3" required placeholder="Tell us about your rooms, exterior surfaces, cabinet count, or preferred timeline..." class="input-pill">{{ old('project_details') }}</textarea>
            <p x-show="fieldErrors.project_details" x-text="fieldErrors.project_details?.[0]" class="mt-1 text-xs font-medium text-brand-crimson"></p>
        </div>

        {{-- Optional Photo Upload (up to 5 images, JPG/PNG/WebP, max 5MB each) --}}
        <div>
            <label class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-brand-navy">
                Upload Photos <span class="font-normal normal-case text-slate-400">(Optional — up to 5 JPG, PNG or WebP images, max 5MB each for a faster estimate)</span>
            </label>
            <div class="rounded-2xl border-2 border-dashed border-slate-300 bg-brand-gray-soft/70 p-4 text-center transition hover:border-brand-blue">
                <input
                    x-ref="photoInput"
                    type="file"
                    name="photos[]"
                    multiple
                    accept=".jpg,.jpeg,.png,.webp,image/jpeg,image/png,image/webp"
                    @change="handleFiles($event)"
                    class="block w-full cursor-pointer text-xs text-slate-500 file:mr-3 file:rounded-full file:border-0 file:bg-brand-navy file:px-4 file:py-2 file:font-heading file:text-xs file:font-bold file:uppercase file:text-white hover:file:bg-brand-blue"
                >
                <p x-show="fileError" x-text="fileError" class="mt-2 text-xs font-semibold text-brand-crimson"></p>

                <template x-if="files.length > 0">
                    <div class="mt-3">
                        <div class="grid grid-cols-3 gap-2 sm:grid-cols-5">
                            <template x-for="(file, idx) in files" :key="idx">
                                <div class="overflow-hidden rounded-xl border border-slate-200 bg-white p-1 text-left">
                                    <img :src="file.preview" :alt="file.name" class="h-14 w-full rounded-lg object-cover">
                                    <p class="mt-1 truncate text-[10px] font-medium text-slate-600" x-text="file.name"></p>
                                </div>
                            </template>
                        </div>
                        <button type="button" @click="clearFiles()" class="mt-2 text-xs font-semibold text-brand-crimson underline">
                            Clear selected photos
                        </button>
                    </div>
                </template>
            </div>
        </div>

        <div class="pt-2">
            <button type="submit" :disabled="submitting" class="btn-primary w-full py-4 text-sm disabled:opacity-60">
                <span x-show="!submitting">Get My Free Quote</span>
                <span x-show="submitting" x-cloak>Sending Your Request...</span>
                <svg x-show="!submitting" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
            </button>
            <p class="mt-2.5 text-center text-xs font-semibold tracking-wide text-slate-500">
                100% Free &bull; No Obligation &bull; $0 Money Upfront
            </p>
        </div>
    </form>
</div>
