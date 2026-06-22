@php
    use App\Support\PhoneNumber;
    $phoneNormalised = PhoneNumber::normalise($settings->get('business.phone'));
    $waNormalised = PhoneNumber::normalise($settings->get('business.whatsapp'));
    $nav = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'services.index', 'label' => 'Services'],
        ['route' => 'gallery', 'label' => 'Gallery'],
    ];
    if (config('features.content_management')) {
        $nav[] = ['route' => 'news.index', 'label' => 'News'];
    }
    $nav[] = ['route' => 'about', 'label' => 'About'];
    $nav[] = ['route' => 'contact', 'label' => 'Contact'];
@endphp

<header data-site-header
        x-data="{ open: false }"
        class="sticky top-0 z-40 transition-all duration-300 [&.is-scrolled]:bg-ink/90 [&.is-scrolled]:shadow-[0_8px_30px_-12px_rgba(0,0,0,0.6)] [&.is-scrolled]:border-b [&.is-scrolled]:border-white/10 [&.is-scrolled]:backdrop-blur-md bg-ink/40 backdrop-blur-sm">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between h-[68px]">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group" aria-label="{{ $settings->get('business.name') }} — home">
                <span class="rounded-xl bg-white shadow-sm ring-1 ring-black/5 p-1.5">
                    <img src="{{ asset('images/logo.jpg') }}" alt="{{ $settings->get('business.name') }} logo"
                         class="h-10 w-auto rounded-lg" width="110" height="40">
                </span>
            </a>

            <nav class="hidden md:flex items-center gap-7" aria-label="Primary">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="nav-link {{ request()->routeIs($item['route']) ? 'text-gold' : 'text-cream hover:text-gold' }}"
                       @if(request()->routeIs($item['route'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="hidden md:flex items-center gap-2">
                @if($waNormalised)
                    <a href="https://wa.me/{{ ltrim($waNormalised, '+') }}" rel="noopener"
                       class="btn btn-outline !px-4 !py-2.5" aria-label="WhatsApp us">
                        <x-icon name="whatsapp" class="w-5 h-5 text-[#25D366]" />
                        <span class="text-cream">WhatsApp</span>
                    </a>
                @endif
                <a href="{{ route('booking.create') }}" class="btn btn-primary !px-5 !py-2.5">
                    Book a Service <x-icon name="arrow-right" class="w-4 h-4" />
                </a>
            </div>

            <button type="button" class="md:hidden inline-flex items-center justify-center rounded-xl p-2.5 text-cream ring-1 ring-white/15 bg-white/5"
                    @click="open = !open" :aria-expanded="open.toString()" aria-controls="mobile-nav" aria-label="Toggle menu">
                <x-icon name="menu" x-show="!open" class="w-6 h-6" />
                <x-icon name="x" x-show="open" x-cloak class="w-6 h-6" />
            </button>
        </div>
    </div>

    <nav id="mobile-nav" class="md:hidden border-t border-white/10 bg-ink" x-show="open"
         x-transition.origin.top x-cloak aria-label="Mobile">
        <div class="px-4 py-4 space-y-1">
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="block rounded-lg px-3 py-2.5 font-semibold text-cream hover:bg-white/5">{{ $item['label'] }}</a>
            @endforeach
            <div class="pt-2 grid gap-2">
                <a href="{{ route('booking.create') }}" class="btn btn-primary w-full">Book a Service</a>
                @if($phoneNormalised)<a href="tel:{{ $phoneNormalised }}" class="btn btn-outline w-full"><x-icon name="phone" class="w-5 h-5"/> Call the Workshop</a>@endif
                @if($waNormalised)<a href="https://wa.me/{{ ltrim($waNormalised, '+') }}" rel="noopener" class="btn btn-outline w-full"><x-icon name="whatsapp" class="w-5 h-5 text-[#25D366]"/> WhatsApp Us</a>@endif
            </div>
        </div>
    </nav>
</header>
