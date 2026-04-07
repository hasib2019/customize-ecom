<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $websiteSetting?->site_name ?: config('app.name', 'SuperFirst Ecommerce') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-gray-950 text-white antialiased">
        @php
            $featureItems = $landingPage?->feature_items ?: $defaultFeatureItems;
        @endphp
        <main class="mx-auto flex min-h-screen max-w-7xl flex-col px-6 py-12 lg:px-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm uppercase tracking-[0.3em] text-indigo-300">{{ $landingPage?->eyebrow ?: 'Laravel Ecommerce Starter' }}</p>
                    <h1 class="mt-4 text-4xl font-bold tracking-tight sm:text-6xl">{{ $landingPage?->hero_title ?: ($websiteSetting?->site_name ?: 'SuperFirst Ecommerce') }}</h1>
                    <p class="mt-4 max-w-2xl text-lg text-gray-300">
                        {{ $landingPage?->hero_description ?: ($websiteSetting?->site_tagline ?: 'Multi-landing-page ecommerce platform with product management, role-based users, POS, courier workflow, orders, coupons, invoices, reports, and delivery tracking.') }}
                    </p>
                </div>

                <div class="hidden gap-4 sm:flex">
                    @if ($landingPage?->primary_button_label && $landingPage?->primary_button_url)
                        <a href="{{ $landingPage->primary_button_url }}" class="rounded-lg bg-indigo-500 px-5 py-3 font-medium text-white transition hover:bg-indigo-400">
                            {{ $landingPage->primary_button_label }}
                        </a>
                    @elseif (! auth()->check())
                        <a href="{{ route('login') }}" class="rounded-lg border border-white/20 px-5 py-3 font-medium text-white transition hover:border-indigo-300 hover:text-indigo-200">
                            Login
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-indigo-500 px-5 py-3 font-medium text-white transition hover:bg-indigo-400">
                            Register
                        </a>
                    @elseif (auth()->check())
                        <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-500 px-5 py-3 font-medium text-white transition hover:bg-indigo-400">
                            Open Dashboard
                        </a>
                    @endif

                    @if ($landingPage?->secondary_button_label && $landingPage?->secondary_button_url)
                        <a href="{{ $landingPage->secondary_button_url }}" class="rounded-lg border border-white/20 px-5 py-3 font-medium text-white transition hover:border-indigo-300 hover:text-indigo-200">
                            {{ $landingPage->secondary_button_label }}
                        </a>
                    @endif
                </div>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-3">
                @foreach ($featureItems as $module)
                    <div class="rounded-2xl border border-white/10 bg-white/5 p-6 shadow-lg shadow-black/20">
                        <h2 class="text-lg font-semibold text-white">{{ $module }}</h2>
                    </div>
                @endforeach
            </div>

            <div class="mt-12 rounded-2xl border border-indigo-400/30 bg-indigo-500/10 p-6 text-sm text-indigo-100">
                {{ $landingPage?->footer_note ?: 'Starter foundation already includes Laravel 12, authentication scaffolding, and role/permission setup. Full project scope is documented in docs/ECOMMERCE_MASTER_PLAN.md.' }}
                @if ($websiteSetting?->support_email || $websiteSetting?->support_phone)
                    <div class="mt-2">
                        Support:
                        {{ $websiteSetting->support_email ?? 'N/A' }}
                        @if ($websiteSetting?->support_phone)
                            | {{ $websiteSetting->support_phone }}
                        @endif
                    </div>
                @endif
            </div>
        </main>
    </body>
</html>
