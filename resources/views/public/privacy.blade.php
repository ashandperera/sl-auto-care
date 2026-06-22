@extends('layouts.public')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-12 prose max-w-none">
    <h1 class="text-3xl font-bold text-cream">Privacy Policy</h1>
    <p class="text-sm text-cream/50">Policy version {{ $settings->get('legal.version') }}. <em>REQUIRES BUSINESS / LEGAL APPROVAL before launch.</em></p>

    <h2 class="text-cream">What we collect</h2>
    <p>When you submit a booking request we collect your name, mobile phone number, optional email
       address, vehicle details, selected services and your preferred date and time, plus any notes
       you provide.</p>

    <h2 class="text-cream">How we use it</h2>
    <p>We use this information to contact you about your booking and to provide our services. We store
       your privacy consent with each booking. Marketing consent, if given, is recorded separately and
       is never assumed from a booking.</p>

    <h2 class="text-cream">How we contact you</h2>
    <p>Our team may contact you by phone, WhatsApp or email regarding your booking. You can ask us to
       stop marketing communications at any time.</p>

    <h2 class="text-cream">Data retention &amp; security</h2>
    <p>We keep booking records for operational and historical purposes and protect them using
       appropriate security measures. We do not sell your information.</p>

    <h2 class="text-cream">Contact</h2>
    <p>For privacy questions, contact us at
       <a href="mailto:{{ $settings->get('business.email') }}">{{ $settings->get('business.email') }}</a>.</p>
</div>
@endsection
