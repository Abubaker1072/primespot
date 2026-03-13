@php
    $title = 'Pricing — Prime Spot';
    /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Service[] $services */
@endphp

@extends('layouts.app')

@section('content')
    <section class="relative">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
            <div class="text-center max-w-2xl mx-auto mb-10">
                <p class="text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">Simple monthly pricing</p>
                <h1 class="mt-2 font-display text-3xl sm:text-4xl font-semibold text-white tracking-tight">
                    Pay once a month. That’s it.
                </h1>
                <p class="mt-3 text-sm text-slate-200/90">
                    All prices are per person, per month. You only pay after we confirm slot availability with you
                    directly on WhatsApp.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">
                @foreach($services as $service)
                    <div class="reveal rounded-2xl border border-white/10 bg-slate-950/75 backdrop-blur-xl p-5 flex flex-col justify-between hover:border-emerald-400/40 hover:scale-[1.02] transition-all duration-300">
                        <div class="flex items-start gap-3">
                            @include('components.service-icon', ['service' => $service, 'class' => 'h-11 w-11'])
                            <div class="space-y-1 flex-1 min-w-0">
                                <p class="text-[11px] font-medium uppercase tracking-[0.22em] text-slate-400">
                                    {{ $service->category ?? 'Premium Access' }}
                                </p>
                                <h2 class="text-sm font-semibold text-white">{{ $service->name }}</h2>
                            </div>
                        </div>

                        <div class="mt-4">
                            @if($service->price_per_month)
                                <p class="text-xs text-slate-200">
                                    <span class="text-emerald-300 font-semibold text-xl">
                                        {{ $service->currency }} {{ number_format($service->price_per_month, 0) }}
                                    </span>
                                    <span class="text-slate-400 text-xs">/ month</span>
                                </p>
                            @else
                                <p class="text-xs text-slate-300">
                                    Custom pricing — ask on WhatsApp.
                                </p>
                            @endif
                        </div>

                        <div class="mt-5 flex items-center justify-between gap-3">
                            <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to know the pricing for '.$service->name.' from Prime Spot') }}"
                               class="inline-flex flex-1 items-center justify-center gap-2 rounded-full bg-slate-900/80 px-4 py-2 text-xs font-semibold text-slate-100 hover:bg-emerald-500 hover:text-slate-950 transition">
                                <span>Ask on WhatsApp</span>
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="rounded-2xl border border-emerald-500/40 bg-emerald-500/10 p-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="text-sm text-emerald-50">
                    <p class="font-semibold">Bulk or reseller pricing?</p>
                    <p class="text-emerald-100/90 text-xs mt-1">
                        If you manage multiple clients or want to resell screens, message us with your monthly volume and we’ll send you a custom quote.
                    </p>
                </div>
                <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want bulk / reseller pricing for Prime Spot services') }}"
                   class="inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:bg-emerald-400 transition">
                    <span>Talk about bulk pricing</span>
                </a>
            </div>
        </div>
    </section>
@endsection

