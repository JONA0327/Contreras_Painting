@extends('layouts.app')

@section('content')
    <x-page-hero
        eyebrow="Legal & Homeowner Data Protection"
        title="Privacy Policy"
        subtitle="How Contreras Painting Services collects, uses, and protects your contact details and project photos."
        :breadcrumbs="$breadcrumbs"
    />

    <section class="bg-white py-16 sm:py-20">
        <div class="mx-auto max-w-4xl px-4 sm:px-6 lg:px-8">
            <div class="space-y-8 rounded-3xl border border-slate-200/80 bg-brand-gray-soft/40 p-6 sm:p-10">
                <p class="text-xs font-bold uppercase tracking-wider text-brand-crimson">
                    Effective Date: January 1, 2026 &bull; Domain: contreraspaintingservices.com
                </p>

                <div class="space-y-3">
                    <h2 class="font-heading text-2xl font-black text-brand-navy">1. Information We Collect</h2>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        When you request a free painting estimate or contact Contreras Painting Services through our website forms, phone calls, or SMS text messages, we collect only the information you voluntarily provide: your full name, phone number, email address, property ZIP code, selected painting service, project description, and any optional project photographs you choose to upload or text to us.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="font-heading text-2xl font-black text-brand-navy">2. How We Use Your Information &amp; Uploaded Photos</h2>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        All contact details and project photographs submitted via our estimate forms are used <strong>exclusively</strong> to:
                    </p>
                    <ul class="list-disc space-y-2 pl-6 text-sm text-brand-body sm:text-base">
                        <li>Review the scope of your residential painting, staining, cabinet, or drywall repair project.</li>
                        <li>Prepare and deliver an accurate, itemized free painting estimate.</li>
                        <li>Contact you by phone, SMS, or email regarding your estimate, scheduling, or active project.</li>
                    </ul>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        We will never publish photographs of your property on our website or social media without your explicit prior consent.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="font-heading text-2xl font-black text-brand-navy">3. No Sale of Personal Data to Third Parties</h2>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        <strong>Contreras Painting Services does not sell, rent, trade, or share your personal contact information, phone number, or uploaded photos with third-party marketers or lead brokers.</strong> Information is accessed solely by our team and essential service providers (such as secure web hosting and email delivery) solely to respond to your request.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="font-heading text-2xl font-black text-brand-navy">4. Data Storage &amp; Security</h2>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        We apply reasonable technical and administrative safeguards, including HTTPS encryption and restricted server access, to protect quote submissions and uploaded image files from unauthorized access or disclosure.
                    </p>
                </div>

                <div class="space-y-3">
                    <h2 class="font-heading text-2xl font-black text-brand-navy">5. Your Choices &amp; Deletion Requests</h2>
                    <p class="text-sm leading-relaxed text-brand-body sm:text-base">
                        You may opt out of SMS or email follow-ups at any time, or request that we delete your estimate record and uploaded photos by contacting us directly:
                    </p>
                    <div class="rounded-2xl border border-slate-200 bg-white p-5 text-sm text-brand-navy">
                        <p class="font-heading font-extrabold">Contreras Painting Services (Contreras Painting LLC)</p>
                        <p class="mt-1">San Antonio, TX &amp; Surrounding Areas</p>
                        <p class="mt-1">Phone: <a href="tel:{{ $site['phone_e164'] }}" class="font-bold text-brand-crimson underline">{{ $site['phone_display'] }}</a></p>
                        <p class="mt-1">Email: <a href="mailto:{{ $site['email'] }}" class="font-bold text-brand-blue underline">{{ $site['email'] }}</a></p>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
