@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-7xl px-4 py-12">
    <header class="max-w-2xl">
        <h1 class="text-3xl md:text-4xl font-bold text-navy">Our Services</h1>
        <p class="mt-3 text-charcoal/70">Detailing, protection, interior care and maintenance — carried out with attention to detail.</p>
    </header>

    @forelse($categories as $category)
        <section class="mt-12">
            <h2 class="text-xl font-bold text-navy border-b pb-2">{{ $category->name }}</h2>
            @if($category->description)
                <p class="mt-2 text-sm text-charcoal/70">{{ $category->description }}</p>
            @endif
            <div class="mt-6 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($category->services as $service)
                    <article class="bg-white rounded-lg border p-6 flex flex-col">
                        <h3 class="text-lg font-semibold text-navy">{{ $service->name }}</h3>
                        <p class="mt-2 text-sm text-charcoal/70 flex-1">{{ $service->short_description }}</p>
                        <div class="mt-4 flex items-center justify-between">
                            <span class="font-numeric text-gold font-semibold">{{ $service->priceLabel() }}</span>
                            @if($service->estimated_duration_minutes)
                                <span class="text-xs text-charcoal/50">~{{ $service->estimated_duration_minutes }} min</span>
                            @endif
                        </div>
                        <div class="mt-4 flex gap-2">
                            <a href="{{ route('services.show', $service) }}" class="btn btn-outline flex-1">Details</a>
                            <a href="{{ route('booking.create', ['service' => $service->slug]) }}" class="btn btn-primary flex-1">Book</a>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    @empty
        <p class="mt-10 text-charcoal/70">Services will be published here soon. Please <a class="text-navy underline" href="{{ route('contact') }}">contact us</a> for details.</p>
    @endforelse
</div>
@endsection
