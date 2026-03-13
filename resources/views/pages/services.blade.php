@php
    $title = 'Services — PrimeSpot';
    /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Service[] $services */
@endphp

@extends('layouts.app')

@section('content')
    {{-- Hero strip --}}
    <section class="relative border-b border-white/5 bg-gradient-to-b from-slate-900/80 to-slate-950/50">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="reveal flex flex-col sm:flex-row sm:items-end sm:justify-between gap-6">
                <div class="space-y-2">
                    <p class="text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">Full catalog</p>
                    <h1 class="font-display text-3xl sm:text-4xl font-semibold text-white tracking-tight">
                        Pick your premium screen.
                    </h1>
                    <p class="text-sm text-slate-200/90 max-w-xl">
                        Every service is manually set up over WhatsApp. No bots, no auto-billing — clear pricing and fast delivery.
                    </p>
                </div>
                <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to ask a question about your premium services') }}"
                   class="reveal inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/20 px-4 py-2.5 text-xs font-semibold text-white hover:bg-white/20 transition shrink-0">
                    Ask pre-sale question
                </a>
            </div>
        </div>
    </section>

    {{-- Services grid --}}
    <section class="relative">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($services as $service)
                    <article class="reveal group rounded-2xl border border-white/10 bg-slate-900/50 backdrop-blur-xl p-6 flex flex-col justify-between hover:border-emerald-400/50 hover:shadow-[0_0_30px_rgba(16,185,129,0.15)] hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-start gap-4">
                            @include('components.service-icon', ['service' => $service, 'class' => 'h-14 w-14 rounded-2xl'])
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <span class="text-[11px] font-medium uppercase tracking-[0.2em] text-slate-400">
                                        {{ $service->category ?? 'Premium Access' }}
                                    </span>
                                    @if($service->is_popular)
                                        <span class="rounded-full bg-emerald-500/20 text-[10px] font-semibold px-2 py-0.5 text-emerald-300 border border-emerald-500/30">Most picked</span>
                                    @endif
                                </div>
                                <h2 class="mt-1.5 text-base font-semibold text-white">{{ $service->name }}</h2>
                            </div>
                        </div>

                        @if($service->short_description)
                            <p class="mt-4 text-xs text-slate-300 leading-relaxed">
                                {{ $service->short_description }}
                            </p>
                        @endif

                        @if($service->price_per_month)
                            <p class="mt-4 flex items-baseline gap-1">
                                <span class="text-emerald-300 font-bold text-lg">{{ $service->currency }} {{ number_format($service->price_per_month, 0) }}</span>
                                <span class="text-slate-400 text-xs">/ month per person</span>
                            </p>
                        @endif

                        <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order '.$service->name.' from PrimeSpot') }}"
                           class="mt-5 inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-500 px-4 py-3 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/30 hover:bg-emerald-400 transition">
                            Order on WhatsApp
                        </a>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    {{-- CTA strip --}}
    <section class="border-t border-white/5 bg-slate-950/80">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <div class="reveal rounded-2xl bg-gradient-to-r from-emerald-500/20 to-sky-500/20 border border-emerald-400/30 p-6 text-center">
                <p class="text-sm font-semibold text-white">✨ Your digital needs in one spot</p>
                <p class="text-xs text-slate-300 mt-1">DM to order or for any enquiries</p>
                <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('Hi, I want to order from PrimeSpot') }}"
                   class="mt-4 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-5 py-2.5 text-sm font-semibold text-slate-950 hover:bg-emerald-400 transition">
                    Chat on WhatsApp
                </a>
            </div>
        </div>
    </section>
@endsection
