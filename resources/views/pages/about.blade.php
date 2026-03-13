@php
    $title = 'About — PrimeSpot';
@endphp

@extends('layouts.app')

@section('content')
    <section class="relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-10">
            {{-- Brand tagline & logo --}}
            <div class="reveal text-center space-y-4">
                @if(file_exists(public_path('images/prime-spot-logo.png')))
                    <img src="{{ asset('images/prime-spot-logo.png') }}" alt="PrimeSpot" class="h-20 w-auto max-w-[200px] mx-auto object-contain" />
                @endif
                <p class="font-display text-lg sm:text-xl font-semibold text-white tracking-tight">
                    PrimeSpot | Premium Subscriptions & Digital Services
                </p>
                <p class="text-sm text-slate-300 max-w-xl mx-auto">
                    Your digital needs in one spot.
                </p>
            </div>

            {{-- Promo graphic (services & payment methods) --}}
            @if(file_exists(public_path('images/prime-spot-promo.png')))
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 overflow-hidden">
                    <img src="{{ asset('images/prime-spot-promo.png') }}" alt="PrimeSpot — Exclusive access, streaming, software & payment options" class="w-full h-auto object-contain" />
                </div>
            @endif

            {{-- Highlights --}}
            <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 backdrop-blur-xl p-6 sm:p-8 space-y-4">
                <h2 class="text-sm font-semibold text-white uppercase tracking-widest text-center">Why choose us</h2>
                <ul class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm text-slate-200">
                    <li class="flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3">
                        <span class="text-xl">💎</span>
                        <span>Premium OTT & Software Subscriptions</span>
                    </li>
                    <li class="flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3">
                        <span class="text-xl">💰</span>
                        <span>Best prices with trusted service</span>
                    </li>
                    <li class="flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3">
                        <span class="text-xl">😊</span>
                        <span>1000+ satisfied customers</span>
                    </li>
                    <li class="flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3">
                        <span class="text-xl">⚡</span>
                        <span>Fast delivery & instant support</span>
                    </li>
                    <li class="flex items-center gap-3 rounded-xl bg-white/5 px-4 py-3 sm:col-span-2">
                        <span class="text-xl">📩</span>
                        <span>DM to order / enquiries</span>
                    </li>
                </ul>
                <p class="text-center text-slate-400 text-xs pt-2">
                    ✨ Your digital needs in one spot
                </p>
            </div>

            <div class="space-y-3 reveal">
                <h2 class="text-sm font-semibold text-white">How it works</h2>
                <ul class="space-y-2 list-disc list-inside marker:text-emerald-400 text-xs text-slate-200/90">
                    <li>You pick the service and send us a WhatsApp message.</li>
                    <li>We confirm slot availability and share pricing clearly.</li>
                    <li>You pay using the local options we share on chat.</li>
                    <li>We send you the login / profile details and basic usage rules.</li>
                </ul>
            </div>

            <div class="space-y-3 reveal">
                <h2 class="text-sm font-semibold text-white">Why people use us</h2>
                <ul class="space-y-2 list-disc list-inside marker:text-emerald-400 text-xs text-slate-200/90">
                    <li>No credit card required for most services.</li>
                    <li>Manual support over WhatsApp for any issues.</li>
                    <li>Shared pricing so you don’t pay full subscription amounts.</li>
                    <li>Flexible — upgrade, downgrade or pause anytime by texting.</li>
                </ul>
            </div>

            <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 backdrop-blur-xl p-5 text-xs text-slate-300 space-y-3">
                <h2 class="text-sm font-semibold text-white">Important</h2>
                <p>
                    PrimeSpot acts as a broker / middle layer. We do not claim to be the official provider of Netflix,
                    Prime Video, Canva, OpenAI, Spotify, YouTube or any other brand listed. All logos and names belong
                    to their respective owners.
                </p>
                <p>
                    By using our services, you agree to respect fair usage and not share credentials beyond the agreed
                    number of users.
                </p>
            </div>
        </div>
    </section>
@endsection
