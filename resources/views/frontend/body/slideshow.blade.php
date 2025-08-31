@php

    $food_categories = App\Models\FoodCategory::get();
    $footerdetail = App\Models\FooterDetails::find(1);

@endphp

<div class="container margin_60_40">
    <div class="main_title">
        <span><em></em></span>
        <h2>{{ __('msg.aboutus') }}</h2>

    </div>
    <div class="container margin_30_40">
        <div class="row">
            <aside class="col-lg-6" id="sidebar_fixed">
                <div id="carouselExampleSlidesOnly" class="carousel slide" data-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <img class="d-block w-100" src="{{ asset('images/slideshow/slider1.jpg') }}" alt="Sushi">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="{{ asset('images/slideshow/slider2.jpg') }}" alt="Wok">
                        </div>
                        <div class="carousel-item">
                            <img class="d-block w-100" src="{{ asset('images/slideshow/slider3.jpg') }}" alt="Grill">
                        </div>
                    </div>
                </div>

            </aside>
            <div class="col-lg-6">
                <p>{!! $footerdetail->about_us !!}</p>
            </div>
            <!-- /col -->
        </div>
    </div>

</div>
