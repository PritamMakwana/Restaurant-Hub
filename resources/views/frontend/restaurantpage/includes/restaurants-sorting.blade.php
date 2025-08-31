<div class="filter_col">
    <div class="inner_bt"><a href="#" class="open_filters"><i class="icon_close"></i></a></div>
    <form method="get" action="{{ route('grid.restaurant.page') }}">
        <div class="filter_type">
            <h4><a href="#filter_1" data-bs-toggle="collapse" class="opened">{{ __('msg.category') }}
                </a></h4>
            <div class="collapse show" id="filter_1">
                <ul>
                    @foreach ($foodCategories as $foodCategory)
                        @php
                            $locale = Request::segment(1);
                            $foodCategory_name =
                                $foodCategory['food_category_name_' . $locale] ?? $foodCategory['foodcategory'];
                        @endphp
                        <li>
                            {{-- {{dd($foodCategory_name)}} --}}
                            <label class="container_check">{{ $foodCategory_name }}
                                <small>{{ $foodCategory['restaurant_count'] }}</small>
                                <input @if (in_array($foodCategory['id'], request()->categories ?? [])) checked @endif type="checkbox"
                                    name="categories[]" value="{{ $foodCategory['id'] }}">
                                <span class="checkmark"></span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            </div>
            <!-- /filter_type -->
            <div class="filter_type">
                <h4><a href="#filter_3" data-bs-toggle="collapse" class="opened">{{ __('msg.price_range') }}</a></h4>
                <div class="collapse show" id="filter_3">
                    <div class="add_bottom_15">
                        <ul>
                            @foreach ($priceRanges as $key => $priceRange)
                                @if (array_key_last($priceRanges) != $key)
                                    <li>
                                        <label class="container_check">€{{ $priceRange }} -
                                            {{ $priceRanges[$key + 1] }}
                                            <input type="radio" @if ($priceRange . '_' . $priceRanges[$key + 1] == request()->price_range) checked @endif
                                                type="checkbox" name="price_range"
                                                value="{{ $priceRange }}_{{ $priceRanges[$key + 1] }}">
                                            <span class="checkmark"></span>
                                        </label>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        </div>
        <!-- /filter_type -->
        <div class="buttons">
            <button type="submit" id="filter_submit" href="#0"
                class="btn_1 full-width">{{ __('msg.filter') }}</a>
        </div>
    </form>
</div>
