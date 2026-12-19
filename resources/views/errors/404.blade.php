@extends('layouts.app')

@section('content')
    <section class="bg-brand-gray-soft py-24">
        <div class="mx-auto max-w-2xl px-4 text-center sm:px-6">
            <span class="inline-flex rounded-full bg-brand-crimson-light px-4 py-1.5 font-heading text-xs font-extrabold uppercase tracking-widest text-brand-crimson">
                404 — Page Not Found
            </span>
            <h1 class="mt-4 font-heading text-4xl font-black text-brand-navy sm:text-5xl">
                We Couldn&rsquo;t Find That Page
            </h1>
            <p class="mt-4 text-base text-brand-body">
                The page you&rsquo;re looking for may have moved. Explore our San Antonio painting services or request your free estimate below.
            </p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('home') }}" class="btn-navy">Back to Home</a>
                <a href="{{ route('services.index') }}" class="btn-outline-navy">View Services</a>
                <button type="button" @click="$dispatch('open-quote-modal')" class="btn-primary">Get a Free Estimate</button>
            </div>
        </div>
    </section>
@endsection
