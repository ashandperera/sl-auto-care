@php
    use App\Support\PhoneNumber;
    $phoneNormalised = PhoneNumber::normalise($settings->get('business.phone'));
    $waNormalised = PhoneNumber::normalise($settings->get('business.whatsapp'));
    $nav = [
        ['route' => 'home', 'label' => 'Home'],
        ['route' => 'services.index', 'label' => 'Services'],
        ['route' => 'gallery', 'label' => 'Gallery'],
        ['route' => 'about', 'label' => 'About'],
        ['route' => 'contact', 'label' => 'Contact'],
    ];
@endphp

<header class="bg-white shadow-sm" x-data="{ open: false }">
    <div class="mx-auto max-w-7xl px-4">
        <div class="flex items-center justify-between h-20">
            <a href="{{ route('home') }}" class="flex items-center gap-3" aria-label="{{ $settings->get('business.name') }} — home">
                <img src="{{ asset('images/logo.jpg') }}" alt="{{ $settings->get('business.name') }} logo"
                     class="h-12 w-auto" width="120" height="48">
                <span class="sr-only">{{ $settings->get('business.name') }}</span>
            </a>

            <nav class="hidden md:flex items-center gap-6" aria-label="Primary">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="text-sm font-semibold text-navy hover:text-gold {{ request()->routeIs($item['route']) ? 'text-gold underline' : '' }}"
                       @if(request()->routeIs($item['route'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
                <a href="{{ route('booking.create') }}" class="btn btn-primary">Book a Service</a>
            </nav>

            <button type="button" class="md:hidden btn btn-outline" @click="open = !open"
                    :aria-expanded="open.toString()" aria-controls="mobile-nav">
                <span x-show="!open">Menu</span>
                <span x-show="open" x-cloak>Close</span>
            </button>
        </div>
    </div>

    <nav id="mobile-nav" class="md:hidden border-t" x-show="open" x-cloak aria-label="Mobile">
        <div class="px-4 py-3 space-y-2">
            @foreach($nav as $item)
                <a href="{{ route($item['route']) }}" class="block py-2 text-navy font-semibold">{{ $item['label'] }}</a>
            @endforeach
            <a href="{{ route('booking.create') }}" class="btn btn-primary w-full">Book a Service</a>
            @if($phoneNormalised)
                <a href="tel:{{ $phoneNormalised }}" class="btn btn-outline w-full">Call the Workshop</a>
            @endif
            @if($waNormalised)
                <a href="https://wa.me/{{ ltrim($waNormalised, '+') }}" class="btn btn-outline w-full" rel="noopener">WhatsApp Us</a>
            @endif
        </div>
    </nav>
</header>
