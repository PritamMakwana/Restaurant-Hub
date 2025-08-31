<div class="row">

    <div class="col-12">
        <div class="main_title version_2">
            <span><em></em></span>
            <h2>{{ __('msg.cities_with_res') }}</h2>
            <a href="{{ route('grid.restaurant.page') }}">{{ __('msg.view_all') }}</a>
        </div>
    </div>

    @php
        $city_postcodes = App\Models\CityPostcode::where('status', '1')->get();

    @endphp
    @foreach ($city_postcodes as $postcode)
        <div class="col-md-3">
            <div class="list_home">
                <ul>
                    <li>
                        <h5>{{ $postcode->postcode }} {{ $postcode->city }} </h5>


                        </a>

                    </li>
                </ul>
            </div>
        </div>
    @endforeach



    <!-- /////////////////////////////////// FOR ORIGINAL PRICE AND DISCOUNT PRICE  //////////////////////////// -->

</div>
<!-- /row -->
<p class="text-center d-block d-md-block d-lg-none"><a href="{{ route('grid.restaurant.page') }}"
        class="btn_1">{{ __('msg.view_all') }}</a></p>
<!-- /button visibile on tablet/mobile only -->
</div>
