@php
    $food_categories = App\Models\FoodCategory::where('fc_features', '1')->get();
@endphp



<div class="bg_gray">
    <div class="container margin_60_40">
        <div class="main_title center">
            <span><em></em></span>
            <h2>{{ __('msg.food_cat') }}</h2>

        </div>
        <!-- /main_title -->
        <div class="owl-carousel owl-theme categories_carousel">
            @foreach ($food_categories as $item)
                <div class="item">
                    <a href="{{ route('grid.restaurant.page') }}">
                        <span>15</span>
                        <span class="ribbon off">{{ __('msg.new') }}</span>
                        <img src="{{ asset($item->fc_image) }}" />
                        <div class="item_title">
                            <h3>
                                @php
                                    $locale = Request::segment(1);
                                    $foodCategoryName = $item->{'food_category_name_' . $locale} ?? $item->foodcategory;
                                    echo $foodCategoryName;
                                @endphp
                            </h3>
                            <small>{{ __('msg.avg_price') }}: {{ $item->fc_averageprice }}</small>
                        </div>
                    </a>
                </div>
            @endforeach

        </div>
    </div>
</div>
