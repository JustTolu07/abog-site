@extends('layouts.app')

@section('title', 'ABog Furniture | Bespoke Furniture & Interiors in Nigeria')
@section('meta_description', 'Bespoke furniture, interiors and joinery made in Nigeria since 1990. Explore ABog collections and request a free quote for your home, office or hospitality project.')

@section('content')
    @push('head')
        <link rel="preload" as="image" href="{{ asset('assets/abog-hero.webp') }}" type="image/webp" fetchpriority="high">
    @endpush

    <x-navbar />
    <x-hero />
    <x-about />
    <x-collections />
    <x-projects />
    <x-heritage />
    <x-experience />
    <x-faq />
    <x-footer />
@endsection


