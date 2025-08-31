@extends('frontend.main_master')
@push('styles')
<link href="{{ asset('frontend/assets/css/listing.css') }}" rel="stylesheet">
@endpush
@section('content')
<main>
    <div class="page_header element_to_stick">
        <div class="container">
            <div class="row">
                <div class="col-xl-8 col-lg-7 col-md-7 d-none d-md-block">
                    <div class="breadcrumbs">
                        <ul>
                            <li><a href="{{ url('/') }}">Home</a></li>
                            <li><a href="{{ route('grid.restaurant.page') }}">Restaurants</a></li>
                        </ul>
                    </div>
                </div>
                <div class="col-xl-4 col-lg-5 col-md-5">
                    <div class="search_bar_list">
                        <input type="text" class="form-control" placeholder="Search again...">
                        <input type="submit" value="Search">
                    </div>
                </div>
            </div>
            <!-- /row -->
        </div>
    </div>
    <!-- /page_header -->
    <div class="container margin_30_40">
        <div class="row">
            <aside class="col-lg-3" id="sidebar_fixed">
                @include('frontend.restaurantpage.includes.restaurants-sorting')
            </aside>
            <div class="col-lg-9">
                @include('frontend.restaurantpage.includes.restaurant_list')

            </div>
            <!-- /col -->
        </div>
    </div>
    <!-- /container -->

</main>
<!-- /main -->
<!-- COMMON SCRIPTS -->
<script src="js/common_scripts.min.js"></script>
<script src="js/common_func.js"></script>
<script src="assets/validate.js"></script>

<!-- SPECIFIC SCRIPTS -->
<script src="js/sticky_sidebar.min.js"></script>
<script src="js/specific_listing.js"></script>

@endsection