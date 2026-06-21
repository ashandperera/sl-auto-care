@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12">
    <h1 class="text-3xl font-bold text-navy">Booking Notice</h1>
    <div class="mt-6 space-y-4 text-charcoal/80">
        <p class="bg-white border-l-4 border-gold p-4">
            {{ $settings->get('booking.terms_notice') }}
        </p>
        <p>When you submit a booking, you are requesting a preferred date and time. A member of our team
           will contact you to confirm availability and finalise the appointment.</p>
        <p>Please provide an accurate phone number so we can reach you. Adding an email is optional but
           helps us send you booking and service information.</p>
    </div>
    <a href="{{ route('booking.create') }}" class="btn btn-primary mt-8">Continue to booking</a>
</div>
@endsection
