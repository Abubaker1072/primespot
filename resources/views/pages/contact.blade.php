@php
    $title = 'Contact — Prime Spot';
@endphp

@extends('layouts.app')

@section('content')
    <section class="relative">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14 space-y-8">
            <div class="space-y-3">
                <p class="text-xs font-semibold tracking-[0.26em] text-slate-400 uppercase">Contact</p>
                <h1 class="font-display text-3xl sm:text-4xl font-semibold text-white tracking-tight">
                    One tap away on WhatsApp.
                </h1>
                <p class="text-sm text-slate-200/90">
                    Order a service, ask a question or discuss a custom deal — everything starts with a WhatsApp message.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <div class="md:col-span-1 space-y-4 text-xs text-slate-200/90">
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">WhatsApp</p>
                        <a href="https://wa.me/{{ config('screensidea.whatsapp_number') }}?text={{ urlencode('I want to order a premium service from Prime Spot') }}"
                           class="mt-1 inline-flex items-center gap-2 rounded-full bg-emerald-500 px-4 py-2 text-xs font-semibold text-slate-950 shadow-lg shadow-emerald-500/40 hover:bg-emerald-400 transition">
                            <span>Chat on WhatsApp</span>
                        </a>
                    </div>
                    <div>
                        <p class="text-[11px] font-semibold uppercase tracking-[0.22em] text-slate-400">Email</p>
                        <a href="mailto:{{ config('screensidea.email') }}" class="mt-1 block text-xs text-slate-100 hover:underline">
                            {{ config('screensidea.email') }}
                        </a>
                    </div>
                </div>

                <div class="md:col-span-2 rounded-2xl border border-white/10 bg-slate-950/80 backdrop-blur-xl p-5">
                    <form class="space-y-4 text-xs text-slate-200" onsubmit="handleContactSubmit(event)">
                        <div>
                            <label class="block mb-1 text-[11px] font-semibold tracking-[0.16em] uppercase text-slate-400">Name</label>
                            <input type="text" name="name" required
                                   class="w-full rounded-xl border border-white/10 bg-slate-900/70 px-3 py-2 text-xs text-slate-50 placeholder:text-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-400 focus:border-emerald-400">
                        </div>
                        <div>
                            <label class="block mb-1 text-[11px] font-semibold tracking-[0.16em] uppercase text-slate-400">Service (optional)</label>
                            <input type="text" name="service"
                                   class="w-full rounded-xl border border-white/10 bg-slate-900/70 px-3 py-2 text-xs text-slate-50 placeholder:text-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-400 focus:border-emerald-400"
                                   placeholder="Netflix, Prime Video, Canva Pro, ChatGPT Plus…">
                        </div>
                        <div>
                            <label class="block mb-1 text-[11px] font-semibold tracking-[0.16em] uppercase text-slate-400">Message</label>
                            <textarea name="message" rows="4" required
                                      class="w-full rounded-xl border border-white/10 bg-slate-900/70 px-3 py-2 text-xs text-slate-50 placeholder:text-slate-500 focus:outline-none focus:ring-1 focus:ring-emerald-400 focus:border-emerald-400"
                                      placeholder="Tell us what you want, how many people, and your preferred start date."></textarea>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <p class="text-[11px] text-slate-400 max-w-xs">
                                This form will open WhatsApp with your message pre-filled. You can edit before sending.
                            </p>
                            <button type="submit"
                                    class="inline-flex items-center gap-2 rounded-full bg-slate-900/80 border border-emerald-400/60 px-4 py-2 text-xs font-semibold text-emerald-200 hover:bg-emerald-500 hover:text-slate-950 transition">
                                <span>Open in WhatsApp</span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <script>
        function handleContactSubmit(event) {
            event.preventDefault();
            const form = event.target;
            const name = form.name.value.trim();
            const service = form.service.value.trim();
            const message = form.message.value.trim();

            let text = 'New inquiry from Prime Spot website:%0A';
            if (name) text += '%0AName: ' + encodeURIComponent(name);
            if (service) text += '%0AService: ' + encodeURIComponent(service);
            if (message) text += '%0AMessage: ' + encodeURIComponent(message);

            const url = 'https://wa.me/{{ config('screensidea.whatsapp_number') }}?text=' + text;
            window.open(url, '_blank');
        }
    </script>
@endsection

