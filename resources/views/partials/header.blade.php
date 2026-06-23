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
    $isHome = request()->routeIs('home');
@endphp

<header data-site-header data-mobile-nav-root
        @if($isHome) data-home-header @endif
        @class([
            'top-0 z-40 transition-all duration-300',
            'fixed inset-x-0 bg-transparent [&.is-scrolled]:bg-ink/95 [&.is-scrolled]:shadow-[0_8px_30px_-12px_rgba(0,0,0,0.6)] [&.is-scrolled]:border-b [&.is-scrolled]:border-white/10 [&.is-scrolled]:backdrop-blur-md' => $isHome,
            'sticky bg-ink/40 backdrop-blur-sm [&.is-scrolled]:bg-ink/90 [&.is-scrolled]:shadow-[0_8px_30px_-12px_rgba(0,0,0,0.6)] [&.is-scrolled]:border-b [&.is-scrolled]:border-white/10 [&.is-scrolled]:backdrop-blur-md' => ! $isHome,
        ])>
    <div class="mx-auto max-w-7xl px-4">
        <div class="header-bar grid h-[68px] grid-cols-[1fr_auto_1fr] items-center">
            <a href="{{ route('home') }}" class="site-brand group flex min-w-0 items-center justify-self-start overflow-hidden" aria-label="{{ $settings->get('business.name') }} — home">
                @if($isHome)
                    <span class="site-brand-logo-wrap" aria-hidden="true">
                        <img src="{{ asset('images/logo.png') }}" alt="" class="site-brand-logo" width="120" height="94" role="presentation">
                    </span>
                @endif
                <span class="site-brand-name font-heading text-sm font-bold uppercase tracking-[0.12em] text-cream transition-colors group-hover:text-gold sm:text-base">
                    <span class="site-brand-full">{{ $settings->get('business.name') }}</span>
                    <span class="site-brand-short">S&amp;L</span>
                </span>
            </a>

            <nav class="hidden items-center gap-7 justify-self-center md:flex" aria-label="Primary">
                @foreach($nav as $item)
                    <a href="{{ route($item['route']) }}"
                       class="nav-link {{ request()->routeIs($item['route']) ? 'text-gold' : 'text-cream hover:text-gold' }}"
                       @if(request()->routeIs($item['route'])) aria-current="page" @endif>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="flex items-center justify-end gap-2 justify-self-end">
                <div class="hidden items-center gap-2 md:flex">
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

                <button type="button" class="mobile-nav-toggle inline-flex items-center justify-center rounded-xl p-2.5 text-cream ring-1 ring-white/15 bg-white/5 md:hidden"
                        data-mobile-nav-toggle aria-expanded="false" aria-controls="mobile-nav" aria-label="Toggle menu">
                    <x-icon name="menu" class="w-6 h-6 nav-icon-menu" />
                    <x-icon name="x" class="w-6 h-6 nav-icon-close" />
                </button>
            </div>
        </div>
    </div>

    <nav id="mobile-nav" class="md:hidden border-t border-white/10 bg-ink" aria-label="Mobile">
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
