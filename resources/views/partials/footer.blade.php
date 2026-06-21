@php
    use App\Support\PhoneNumber;
    $phoneNormalised = PhoneNumber::normalise($settings->get('business.phone'));
    $waNormalised = PhoneNumber::normalise($settings->get('business.whatsapp'));
    $fb = $settings->get('social.facebook');
    $ig = $settings->get('social.instagram');
@endphp

<footer class="bg-navy text-white mt-12">
    <div class="mx-auto max-w-7xl px-4 py-10 grid gap-8 md:grid-cols-3">
        <div>
            <h2 class="text-lg font-semibold text-gold">{{ $settings->get('business.name') }}</h2>
            <p class="mt-2 text-sm text-white/80">{{ $settings->get('business.tagline') }}</p>
            <address class="mt-3 not-italic text-sm text-white/80">{!! nl2br(e($settings->get('business.address'))) !!}</address>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-white/70">Contact</h3>
            <ul class="mt-3 space-y-2 text-sm">
                @if($phoneNormalised)
                    <li><a class="hover:text-gold" href="tel:{{ $phoneNormalised }}">Call: {{ $settings->get('business.phone') }}</a></li>
                @endif
                @if($waNormalised)
                    <li><a class="hover:text-gold" rel="noopener" href="https://wa.me/{{ ltrim($waNormalised, '+') }}">WhatsApp Us</a></li>
                @endif
                <li><a class="hover:text-gold" href="mailto:{{ $settings->get('business.email') }}">{{ $settings->get('business.email') }}</a></li>
                <li><a class="hover:text-gold" href="{{ route('contact') }}">Get Directions</a></li>
            </ul>
        </div>

        <div>
            <h3 class="text-sm font-semibold uppercase tracking-wide text-white/70">Opening Hours</h3>
            <p class="mt-3 text-sm text-white/80">{!! nl2br(e($settings->get('business.hours'))) !!}</p>
            @if($fb || $ig)
                <div class="mt-4 flex gap-4 text-sm">
                    @if($fb)<a class="hover:text-gold" rel="noopener" href="{{ $fb }}">Facebook</a>@endif
                    @if($ig)<a class="hover:text-gold" rel="noopener" href="{{ $ig }}">Instagram</a>@endif
                </div>
            @endif
        </div>
    </div>

    <div class="border-t border-white/10">
        <div class="mx-auto max-w-7xl px-4 py-4 flex flex-col sm:flex-row justify-between gap-2 text-xs text-white/60">
            <p>&copy; {{ now()->year }} {{ $settings->get('business.name') }}. All rights reserved.</p>
            <nav class="flex gap-4" aria-label="Legal">
                <a class="hover:text-gold" href="{{ route('privacy') }}">Privacy Policy</a>
                <a class="hover:text-gold" href="{{ route('booking.terms') }}">Booking Notice</a>
            </nav>
        </div>
    </div>
</footer>
