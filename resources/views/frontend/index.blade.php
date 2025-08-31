@extends('frontend.main_master')
@push('styles')
    <link href="{{ asset('frontend/assets/css/home.css') }}" rel="stylesheet">
@endpush
@php
    $footerdetail = App\Models\FooterDetails::find(1);
    $openingshours = App\Models\Openingshour::find(1);

@endphp

@section('title')
    {{ $footerdetail->title }}
@endsection


@section('content')
    <main>
        <!-- Slider Beglin -->
        @include('frontend.body.main_slider')
        <!-- Slider Ends -->
        <!-- /hero_single -->
        <!-- Popular Dishes Begin-->
        @include('frontend.body.popular_dishes')
        <!-- /bg_gray -->
        <!-- Popular Dishes Ends -->
        <!-- Popular Restaurants Begins -->
        @include('frontend.body.popular_restaurants')
        <!--- Nearby Restaurants --->
        @include('frontend.body.nearby_restaurants')
        <!-- /container -->
        <!-- Popular Restaurant Ends -->
        <!-- Main Advertisement for Restaurant Banner Begins -->
        <!-- /carousel -->
        @include('frontend.body.main_restaurant_adbanner')
        <!-- Main Advertisement for Restaurant Banner Ends -->
        <!-- /banner -->
        <!-- Restauarnt Hot Deal Begins -->
        @include('frontend.body.cities_with_restauranthub')
        <!--/call_section-->
        <!-- Restauarnt Hot Deal Ends -->
        <!-- Restaurant Listing Begins  -->
        @include('frontend.body.restaurant_application')
        @include('frontend.body.guestUserModal')
        <!-- Restaurant Listing Ends -->
    </main>
@endsection
