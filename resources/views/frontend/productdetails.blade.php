@extends('frontend.main_master')
@section('content')
    <main>



        @foreach ($restaurants as $restaurant)
            <div class="hero_in detail_page background-image"
                style="background-image: url({{ asset($restaurant->res_bannerimage) }})" width="780" height="180"
                alt="" class="lazy">)">
                <div class="wrapper opacity-mask" data-opacity-mask="rgba(0, 0, 0, 0.5)">

                    <div class="container">
                        <div class="main_info">
                            <div class="row">
                                <div class="col-xl-4 col-lg-5 col-md-6">
                                    <div class="head">
                                        <div class="score"><span>Superb<em>350 Reviews</em></span><strong>8.9</strong>
                                        </div>
                                    </div>

                                    <h1> {{ $restaurant->restaurantname }}</h1>
                                    {{ $restaurant->address }}, {{ $restaurant->postcode }} {{ $restaurant->city }}<a
                                        href="https://www.google.com/maps/dir//Assistance+%E2%80%93+H%C3%B4pitaux+De+Paris,+3+Avenue+Victoria,+75004+Paris,+Francia/@48.8606548,2.3348734,14z/data=!4m15!1m6!3m5!1s0x47e66e1de36f4147:0xb6615b4092e0351f!2sAssistance+Publique+-+H%C3%B4pitaux+de+Paris+(AP-HP)+-+Si%C3%A8ge!8m2!3d48.8568376!4d2.3504305!4m7!1m0!1m5!1m1!1s0x47e67031f8c20147:0xa6a9af76b1e2d899!2m2!1d2.3504327!2d48.8568361"
                                        target="blank">Get directions</a>
                                </div>
                                <div class="col-xl-8 col-lg-7 col-md-6">
                                    <div class="buttons clearfix">
                                        <span class="magnific-gallery">
                                            <a href="img/detail_1.jpg" class="btn_hero" title="Photo title"
                                                data-effect="mfp-zoom-in"><i class="icon_image"></i>View photos</a>
                                            <a href="img/detail_2.jpg" title="Photo title" data-effect="mfp-zoom-in"></a>
                                            <a href="img/detail_3.jpg" title="Photo title" data-effect="mfp-zoom-in"></a>
                                        </span>
                                        <a href="#0" class="btn_hero wishlist"><i class="icon_heart"></i>Wishlist</a>
                                    </div>
                                </div>
                            </div>
                            <!-- /row -->
                        </div>
                        <!-- /main_info -->
                    </div>
                </div>
            </div>
            <!--/hero_in-->


            <div class="page_header element_to_stick" style="margin-top: 0px">
                <div class="container-fluid">
                    <div class="row">
                        <div class="col-xl-8 col-lg-7 col-md-7 d-none d-md-block">
                            <div class="breadcrumbs">
                                <ul>
                                    @foreach ($categories as $category)
                                        <li>
                                            <h6><a
                                                    href="#{{ $category->category_name_en }}">{{ $category->category_name_en }}</a>
                                            </h6>
                                        </li>
                                    @endforeach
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



            <div class="container margin_detail">
                <div class="row">
                    <div class="col-lg-8">

                        <div class="tabs_detail">
                            <ul class="nav nav-tabs" role="tablist">
                                <li class="nav-item">
                                    <a id="tab-A" href="#pane-A" class="nav-link active" data-toggle="tab"
                                        role="tab">Menu</a>
                                </li>
                                <li class="nav-item">
                                    <a id="tab-A" href="#pane-B" class="nav-link" data-toggle="tab"
                                        role="tab">Information</a>
                                </li>
                                <li class="nav-item">
                                    <a id="tab-B" href="#pane-C" class="nav-link" data-toggle="tab"
                                        role="tab">Reviews</a>
                                </li>
                            </ul>

                            <div class="tab-content" role="tablist">
                                <div id="pane-A" class="card tab-pane fade show active" role="tabpanel"
                                    aria-labelledby="tab-A">
                                    <div class="card-header" role="tab" id="heading-A">
                                        <h5>
                                            <a class="collapsed" data-toggle="collapse" href="#collapse-A"
                                                aria-expanded="true" aria-controls="collapse-A">
                                                Menu
                                            </a>
                                        </h5>
                                    </div>
                                    <div id="collapse-A" class="collapse" role="tabpanel" aria-labelledby="heading-A">
                                        <div class="card-body info_content">


                                            @foreach ($categories as $category)
                                                <h2 id="{{ $category->category_name_en }}">{{ $category->category_name_en }}
                                                </h2>
                                                <p>
                                                <figure><img src="{{ asset($category->category_icon) }}" width="780"
                                                        height="180" alt="" class="lazy"></figure>
                                                </p>
                                                <table class="table table-striped cart-list">
                                                    <thead>
                                                        <tr>
                                                            <th>
                                                                Item
                                                            </th>
                                                            <th>
                                                                Price
                                                            </th>
                                                            <th>
                                                                Order
                                                            </th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>

                                                        @foreach ($products as $product)
                                                            @if ($product->category_id == $category->id)
                                                                <tr>

                                                                    <td class="d-md-flex align-items-center">
                                                                        <figure><img
                                                                                src="{{ asset($product->product_thambnail) }}"
                                                                                data-src="{{ asset($product->product_thambnail) }}"
                                                                                width="190" height="160"
                                                                                alt="" class="lazy"></figure>
                                                                        <div class="flex-md-column">

                                                                            <h4>{{ $product->product_name_en }} </h4>

                                                                            @foreach ($multi_img as $img)
                                                                                @if ($img->product_id == $product->id)
                                                                                    <span><img
                                                                                            src="{{ asset($img->photo_name) }}"
                                                                                            width="30"
                                                                                            height="40"></span>
                                                                                @endif
                                                                            @endforeach
                                                                            <p>
                                                                                {{ $product->long_descp_en }}
                                                                            </p>
                                                                        </div>
                                                                    </td>


                                                                    @if ($product->discount_price == null)
                                                                        <td>
                                                                            <strong>€{{ $product->selling_price }}</strong>
                                                                        </td>
                                                                    @else
                                                                        <td>
                                                                            <strong>€{{ $product->discount_price }}</strong>
                                                                        </td>

                                                                        <td>
                                                                            <del>
                                                                                <strong>€{{ $product->selling_price }}</strong>
                                                                            </del>
                                                                        </td>
                                                                    @endif

                                                                    <td class="options">

                                                                        <!-- Button trigger modal -->
                                                                        <button type="button" class="btn_1 small"
                                                                            data-toggle="modal" title="Add to Cart"
                                                                            data-target="#exampleModal"
                                                                            id="{{ $product->id }}"
                                                                            onclick="productView(this.id)">
                                                                            Add to Cart
                                                                        </button>


                                                                    </td>
                                                            @endif
                                                        @endforeach


                                                    </tbody>
                                                </table>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                                <!-- /tab -->
        @endforeach
        <!-- ///////////////////////////////////////// INFO TABS ///////////////////////////////////////////////////// -->
    @endsection
