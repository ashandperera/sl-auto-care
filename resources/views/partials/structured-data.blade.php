@php
    $ld = [
        '@context' => 'https://schema.org',
        '@type' => ['AutoRepair', 'LocalBusiness'],
        'name' => $settings->get('business.name'),
        'description' => $settings->get('seo.default_description'),
        'address' => [
            '@type' => 'PostalAddress',
            'streetAddress' => $settings->get('business.address'),
            'addressLocality' => 'Makola',
            'addressCountry' => 'LK',
        ],
        'telephone' => $settings->get('business.phone'),
        'email' => $settings->get('business.email'),
        'url' => url('/'),
        'image' => asset('images/logo.jpg'),
    ];
    $lat = $settings->get('business.map_lat');
    $lng = $settings->get('business.map_lng');
    if ($lat && $lng) {
        $ld['geo'] = ['@type' => 'GeoCoordinates', 'latitude' => $lat, 'longitude' => $lng];
    }
@endphp
@push('structured-data')
    <script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
@endpush
