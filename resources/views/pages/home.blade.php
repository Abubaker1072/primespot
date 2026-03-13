@php
    $title = 'Prime Spot — Shared Premium Screens & Tools';
    /** @var \Illuminate\Database\Eloquent\Collection|\App\Models\Service[] $popularServices */
@endphp

@extends('layouts.app')

@section('content')
    <section class="relative overflow-hidden reveal">
        <div class="max-w-6xl mx-auto px-4 min-[480px]:px-5 sm:px-6 lg:px-8 py-10 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 sm:gap-12 items-center">
                <div class="space-y-5 sm:space-y-8">
                    <p class="inline-flex items-center gap-2 rounded-full bg-slate-900/70 border border-white/10 px-3 py-1.5 text-[11px] sm:text-xs font-medium text-slate-300 backdrop-blur max-w-full">
                        <span class="h-1.5 w-1.5 flex-shrink-0 rounded-full bg-emerald-400 animate-pulse"></span>
                        <span class="truncate min-w-0">Live broker for Netflix, Prime, Canva Pro, ChatGPT Plus & more</span>
                    </p>

                    <h1 class="font-display text-3xl min-[375px]:text-4xl sm:text-5xl lg:text-6xl font-semibold tracking-tight text-white break-words">
                        Get <span class="bg-gradient-to-r from-emerald-300 via-sky-300 to-fuchsia-400 bg-clip-text text-transparent">premium screens</span>
                        for less than a chai a day.
                    </h1>

                    <p class="text-slate-200/90 text-sm sm:text-base max-w-xl leading-relaxed">
                        Prime Spot connects you with shared premium accounts for Netflix, Prime Video, Canva Pro,
                        ChatGPT Plus, Spotify, YouTube Premium and more — all handled manually over WhatsApp with
                        zero tech headache.
                    </p>

                    <div class="flex flex-wrap items-center gap-3 sm:gap-4">
                        <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order a premium screen from Prime Spot') }}"
                           class="inline-flex items-center justify-center gap-2 rounded-full bg-emerald-500 px-5 py-3 min-h-[44px] sm:py-2.5 text-sm font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:bg-emerald-400 active:scale-[0.98] transition touch-manipulation">
                            <span>Order on WhatsApp</span>
                        </a>
                        <a href="{{ route('services') }}" class="inline-flex items-center min-h-[44px] py-2 text-sm font-medium text-slate-200 hover:text-white underline-offset-4 hover:underline touch-manipulation">
                            View all services
                        </a>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 sm:gap-6 text-xs text-slate-300/80 mt-4">
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-slate-900/70 border border-white/10 text-[10px]">1</span>
                            <span>Select a service</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-slate-900/70 border border-white/10 text-[10px]">2</span>
                            <span>Ping on WhatsApp</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-slate-900/70 border border-white/10 text-[10px]">3</span>
                            <span>Receive login details</span>
                        </div>
                    </div>
                </div>

                <div class="relative mt-8 lg:mt-0">
                    <div class="absolute -top-10 -right-16 h-40 w-40 rounded-full bg-emerald-400/20 blur-3xl pointer-events-none" aria-hidden="true"></div>
                    <div class="absolute -bottom-20 -left-10 h-40 w-40 rounded-full bg-fuchsia-500/25 blur-3xl pointer-events-none" aria-hidden="true"></div>

                    <div class="relative rounded-2xl sm:rounded-3xl border border-white/10 bg-slate-950/70 shadow-2xl shadow-slate-950/60 backdrop-blur-xl p-4 sm:p-6 space-y-4">
                        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 sm:gap-4">
                            <div class="min-w-0">
                                <p class="text-[10px] sm:text-xs uppercase tracking-[0.22em] text-slate-400">Live Screens</p>
                                <p class="mt-1 text-xs sm:text-sm font-semibold text-white">Most popular this week</p>
                            </div>
                            <span class="rounded-full bg-emerald-500/10 px-2.5 py-1 text-[10px] sm:text-[11px] font-semibold text-emerald-300 border border-emerald-500/40 w-fit">
                                Trusted by busy students
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 sm:gap-3">
                            @foreach($popularServices as $service)
                                <div class="reveal group rounded-2xl border border-white/10 bg-slate-900/60 p-4 hover:border-emerald-400/60 hover:shadow-glow hover:scale-[1.02] transition-all duration-300">
                                    <div class="flex items-center gap-3 mb-2">
                                        @include('components.service-icon', ['service' => $service, 'class' => 'h-9 w-9'])
                                        <div class="flex-1 min-w-0">
                                            <p class="text-[10px] font-medium text-slate-400 uppercase tracking-[0.18em]">{{ $service->category ?? 'Premium Access' }}</p>
                                            <p class="text-sm font-semibold text-white">{{ $service->name }}</p>
                                        </div>
                                        @if($service->is_popular)
                                            <span class="rounded-full bg-emerald-500/15 text-[10px] font-semibold px-2 py-0.5 text-emerald-300 flex-shrink-0">Hot</span>
                                        @endif
                                    </div>
                                    @if($service->price_per_month)
                                        <p class="mt-1 text-xs text-slate-300">
                                            <span class="text-emerald-300 font-semibold">
                                                {{ $service->currency }} {{ number_format($service->price_per_month, 0) }}
                                            </span>
                                            <span class="text-slate-400">/ month</span>
                                        </p>
                                    @endif
                                    <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order '.$service->name.' from Prime Spot') }}"
                                       class="mt-3 inline-flex items-center justify-center gap-1 rounded-full bg-slate-800/80 px-3 py-2.5 min-h-[44px] sm:py-1.5 text-[11px] font-semibold text-slate-100 hover:bg-emerald-500 hover:text-slate-950 active:scale-[0.98] transition touch-manipulation">
                                        <span>Order on WhatsApp</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>

                        <p class="text-[11px] text-slate-400/90 pt-1">
                            All payments are handled manually via WhatsApp. No cards, no logins, no tech stress.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Promo graphic (services, payment methods, order CTA) --}}
    @if(file_exists(public_path('images/prime-spot-promo.png')))
        <section class="border-t border-white/5 bg-slate-950/70 reveal">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 lg:py-14">
                <div class="rounded-xl sm:rounded-2xl border border-white/10 bg-slate-950/80 overflow-hidden shadow-xl max-w-full">
                    <img src="{{ asset('images/prime-spot-promo.png') }}" alt="PrimeSpot — Streaming, software, VPN & payment options" class="w-full h-auto max-w-full object-contain" loading="lazy" />
                </div>
            </div>
        </section>
    @endif

    <section class="border-t border-white/5 bg-slate-950/80 reveal">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8 sm:space-y-10">
            <div class="flex flex-col md:flex-row md:items-end md:justify-between gap-4 sm:gap-6">
                <div class="min-w-0">
                    <p class="text-[11px] sm:text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">Why Prime Spot</p>
                    <h2 class="mt-2 font-display text-xl sm:text-2xl lg:text-3xl font-semibold text-white tracking-tight break-words">
                        Built for students, freelancers & small teams.
                    </h2>
                    <p class="mt-3 text-sm text-slate-200/90 max-w-xl">
                        You don’t need international cards or complex subscriptions. Prime Spot handles the
                        headache, you just enjoy the content and tools you need to work, study and relax.
                    </p>
                </div>
                <a href="{{ route('services') }}" class="inline-flex items-center justify-center gap-2 rounded-full bg-slate-900/80 px-4 py-3 min-h-[44px] sm:py-2 text-[11px] font-semibold text-slate-100 hover:bg-slate-800 active:scale-[0.98] transition touch-manipulation shrink-0">
                    <span>Browse all services</span>
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4 sm:gap-6">
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-[11px] font-semibold tracking-[0.22em] text-slate-400 uppercase">Local friendly</p>
                    <p class="text-sm font-semibold text-white">No international card needed</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Pay using local options shared on WhatsApp. We confirm each order manually so you always
                        know exactly what you’re paying for.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-[11px] font-semibold tracking-[0.22em] text-slate-400 uppercase">Human support</p>
                    <p class="text-sm font-semibold text-white">Talk to a real person</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        No bots or automated tickets. You chat directly with a human who helps you pick the right
                        plan, fix issues and upgrade when you’re ready.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-[11px] font-semibold tracking-[0.22em] text-slate-400 uppercase">Shared pricing</p>
                    <p class="text-sm font-semibold text-white">Premium for chai-money</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Because screens are shared, you pay a fraction of the original subscription cost while still
                        enjoying premium features.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-white/5 bg-slate-950/70 reveal">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8 sm:space-y-10">
            <div class="text-center max-w-2xl mx-auto px-1">
                <p class="text-[11px] sm:text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">How it works</p>
                <h2 class="mt-2 font-display text-xl sm:text-2xl lg:text-3xl font-semibold text-white tracking-tight break-words">
                    From idea to screen in under 5 minutes.
                </h2>
                <p class="mt-3 text-sm text-slate-200/90">
                    The whole flow is intentionally simple. No accounts to create on our side, no dashboards to learn,
                    just WhatsApp.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-xs text-slate-200">
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-emerald-400/30 transition-colors">
                    <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/15 text-[11px] text-emerald-300">1</span>
                        Choose
                    </p>
                    <p class="text-sm font-semibold text-white">Pick the service</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Visit the Services page and decide which tools or screens you want to start with.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-emerald-400/30 transition-colors">
                    <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/15 text-[11px] text-emerald-300">2</span>
                        Chat
                    </p>
                    <p class="text-sm font-semibold text-white">Message on WhatsApp</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Use any “Order on WhatsApp” button and tell us what you want and for how many people.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-emerald-400/30 transition-colors">
                    <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/15 text-[11px] text-emerald-300">3</span>
                        Confirm
                    </p>
                    <p class="text-sm font-semibold text-white">We share pricing</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        We confirm slot availability, pricing and simple rules so there are no surprises later.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-emerald-400/30 transition-colors">
                    <p class="inline-flex items-center gap-2 text-[11px] font-semibold uppercase tracking-[0.16em] text-slate-400">
                        <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-emerald-500/15 text-[11px] text-emerald-300">4</span>
                        Enjoy
                    </p>
                    <p class="text-sm font-semibold text-white">Get access</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        After payment, we send you the login or profile details. You’re ready to binge, design or work.
                    </p>
                </div>
            </div>
        </div>
    </section>

    <section class="border-t border-white/5 bg-slate-950/80 reveal">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12 space-y-8 sm:space-y-10">
            <div class="text-center max-w-2xl mx-auto px-1">
                <p class="text-[11px] sm:text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">Common questions</p>
                <h2 class="mt-2 font-display text-xl sm:text-2xl lg:text-3xl font-semibold text-white tracking-tight break-words">
                    FAQ before you hit WhatsApp.
                </h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-6 text-xs text-slate-200">
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-sm font-semibold text-white">Is this safe?</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        We only share slots we actively manage and monitor. You never share your own card or billing
                        details with us — everything is handled from our side.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-sm font-semibold text-white">How do renewals work?</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Before your month ends, we’ll ping you on WhatsApp. You can renew, pause or upgrade. No
                        automatic charges.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-sm font-semibold text-white">Can I share with friends?</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Yes, as long as it fits inside the plan rules (for example, number of allowed profiles). Just
                        tell us up front so we can suggest the right option.
                    </p>
                </div>
                <div class="reveal rounded-2xl border border-white/10 bg-slate-950/80 p-5 space-y-2 hover:border-white/20 transition-colors">
                    <p class="text-sm font-semibold text-white">What if something stops working?</p>
                    <p class="text-xs text-slate-300 leading-relaxed">
                        Message us on WhatsApp. We’ll verify and either fix the access or provide an alternative slot
                        according to our simple support rules.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection

