@php
    use App\Support\PhoneNumber;
    $phoneNormalised = PhoneNumber::normalise($settings->get('business.phone'));
    $waNormalised = PhoneNumber::normalise($settings->get('business.whatsapp'));
    $fb = $settings->get('social.facebook');
    $ig = $settings->get('social.instagram');
@endphp

<footer class="relative mt-20 bg-ink text-white overflow-hidden">
    <div class="absolute inset-0 bg-grid opacity-60" aria-hidden="true"></div>

    {{-- CTA band (hidden on homepage — hero already has booking CTAs) --}}
    @unless(request()->routeIs('home'))
    <div class="relative mx-auto max-w-7xl px-4 pt-14">
        <div class="glass-dark rounded-3xl px-6 py-10 sm:px-10 flex flex-col md:flex-row items-center justify-between gap-6">
            <div>
                <p class="eyebrow"><x-icon name="sparkles" class="w-4 h-4"/> Ready when you are</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold">Give your vehicle the care it deserves.</h2>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('booking.create') }}" class="btn btn-primary">Book a Service <x-icon name="arrow-right" class="w-4 h-4"/></a>
                @if($waNormalised)<a href="https://wa.me/{{ ltrim($waNormalised, '+') }}" rel="noopener" class="btn btn-ghost-light"><x-icon name="whatsapp" class="w-5 h-5"/> WhatsApp</a>@endif
            </div>
        </div>
    </div>
    @endunless

    <div @class([
        'relative mx-auto max-w-7xl px-4 py-12 grid gap-10 md:grid-cols-4',
        'pt-14' => request()->routeIs('home'),
    ])>
        <div class="md:col-span-1">
            <span class="inline-flex rounded-xl bg-white p-2 shadow-sm">
                <img src="{{ asset('images/logo.jpg') }}" alt="{{ $settings->get('business.name') }} logo" class="h-10 w-auto rounded-lg" width="110" height="40">
            </span>
            <p class="mt-4 text-sm text-white/70 max-w-xs">{{ $settings->get('business.tagline') }}</p>
            <div class="mt-4 flex gap-3">
                @if($fb)<a href="{{ $fb }}" rel="noopener" aria-label="Facebook" class="rounded-full p-2 ring-1 ring-white/15 hover:ring-gold hover:text-gold transition"><x-icon name="facebook" class="w-5 h-5"/></a>@endif
                @if($ig)<a href="{{ $ig }}" rel="noopener" aria-label="Instagram" class="rounded-full p-2 ring-1 ring-white/15 hover:ring-gold hover:text-gold transition"><x-icon name="instagram" class="w-5 h-5"/></a>@endif
            </div>
        </div>

        <nav class="text-sm" aria-label="Explore">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold">Explore</h3>
            <ul class="mt-4 space-y-2.5 text-white/75">
                <li><a class="hover:text-gold transition" href="{{ route('services.index') }}">Services</a></li>
                <li><a class="hover:text-gold transition" href="{{ route('gallery') }}">Gallery</a></li>
                <li><a class="hover:text-gold transition" href="{{ route('about') }}">About</a></li>
                <li><a class="hover:text-gold transition" href="{{ route('booking.create') }}">Book a Service</a></li>
            </ul>
        </nav>

        <div class="text-sm">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold">Contact</h3>
            <ul class="mt-4 space-y-2.5 text-white/75">
                @if($phoneNormalised)<li><a class="inline-flex items-center gap-2 hover:text-gold transition" href="tel:{{ $phoneNormalised }}"><x-icon name="phone" class="w-4 h-4"/> {{ $settings->get('business.phone') }}</a></li>@endif
                @if($waNormalised)<li><a class="inline-flex items-center gap-2 hover:text-gold transition" rel="noopener" href="https://wa.me/{{ ltrim($waNormalised, '+') }}"><x-icon name="whatsapp" class="w-4 h-4"/> WhatsApp</a></li>@endif
                <li><a class="inline-flex items-center gap-2 hover:text-gold transition" href="mailto:{{ $settings->get('business.email') }}"><x-icon name="mail" class="w-4 h-4"/> Email us</a></li>
                <li><a class="inline-flex items-center gap-2 hover:text-gold transition" href="{{ route('contact') }}"><x-icon name="navigation" class="w-4 h-4"/> Get Directions</a></li>
            </ul>
        </div>

        <div class="text-sm">
            <h3 class="text-xs font-semibold uppercase tracking-[0.18em] text-gold">Visit</h3>
            <address class="mt-4 not-italic text-white/75">{!! nl2br(e($settings->get('business.address'))) !!}</address>
            <p class="mt-3 inline-flex items-center gap-2 text-white/75"><x-icon name="clock" class="w-4 h-4"/> {!! nl2br(e($settings->get('business.hours'))) !!}</p>
        </div>
    </div>

    <div class="relative border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-5 flex flex-col sm:flex-row justify-between gap-2 text-xs text-white/55">
            <p>&copy; {{ now()->year }} {{ $settings->get('business.name') }}. All rights reserved.</p>
            <nav class="flex gap-5" aria-label="Legal">
                <a class="hover:text-gold transition" href="{{ route('privacy') }}">Privacy Policy</a>
                <a class="hover:text-gold transition" href="{{ route('booking.terms') }}">Booking Notice</a>
            </nav>
        </div>
    </div>
</footer>
