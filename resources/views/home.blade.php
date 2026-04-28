@extends('layouts.app')

@section('title', ($siteSettings['site_title'] ?? 'Magy Adventures') . ' — ' . ($siteSettings['site_Slogan'] ?? 'Sport Is Life'))

@section('content')
    <main>
        @include('partials.home.hero')
        @include('partials.home.featured-trips')
        @include('partials.home.trips-grid')
        @include('partials.home.services')
        @include('partials.home.testimonials')
        @include('partials.home.cta-strip')
    </main>

    @include('partials.home.footer')
    @include('partials.home.cart-sidebar')
    @include('partials.home.login-modal')
@endsection

@push('scripts')
    <script>
        // Any page-specific JS can go here
    </script>
@endpush
