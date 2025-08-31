@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>


            <div class="col-12">
                <p class="align-right">
                    @haveaccess('add.restaurant')
                        <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                                Info</a></button>
                    @endhaveaccess
                    @haveaccess('add.open')
                        <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                            </a></button>
                    @endhaveaccess
                    @haveaccess('view.deliverypostcode')
                        <button class="btn btn-danger"><a href="{{ route('view.deliverypostcode') }}"
                                class="text-white">Delivery Postcodes </a></button>
                    @endhaveaccess
                </p>


            </div>


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-file"></i>Basic info</h2>
                </div>
                @if (!checkAccess('restaurant.store'))
                    <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                        consult
                        with your administrator if you require access.</p>
                @endif
                <form method="POST" action="{{ route('restaurant.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">


                        <div class="col-md-4 center">
                            <div class="form-group">

                                <label>Select Merchant (Seller Name) </label>
                                <select class="custom-select" name="ownername">
                                    <option value="" selected="" disabled="">Select Merchant Name</option>
                                    @php
                                        $sellers = App\Models\Seller::orderBy('name', 'asc')->get();
                                    @endphp
                                    @foreach ($sellers as $item)
                                        <option value="{{ $item->name }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>

                        {{-- <div class="col-md-4 center">
                            <div class="form-group">

                                <label>Select Merchant (Seller ID) </label>
                                <select class="custom-select" name="seller_id">
                                    <option value="" selected="">Select Merchant Name</option>
                                    @php
                                        $sellers = App\Models\Seller::orderBy('name', 'asc')->get();
                                    @endphp
                                    @foreach ($sellers as $item)
                                        <option value="{{ $item->id }}">{{ $item->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div> --}}

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Restaurant Name * </label>
                                <input type="text" class="form-control" name="restaurantname" required>
                                <!-- @error('restaurant_name')
        <span class="text-danger">{{ $message }} </span>
    @enderror -->
                            </div>
                        </div>


                        <div class="col-md-4 center">
                            <div class="form-group">

                                <label>Select Food (Dish) Category</label>
                                <select class="custom-select" name="category">
                                    <option value="" selected="" disabled="">Select Category</option>
                                    @php
                                        $food_categories = App\Models\FoodCategory::orderBy(
                                            'foodcategory',
                                            'asc',
                                        )->get();
                                    @endphp
                                    @foreach ($food_categories as $item)
                                        <option value="{{ $item->foodcategory }}">{{ $item->foodcategory }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>


                        {{-- <div class="col-md-4 center">
                        <div class="form-group">

                            <label>Select Food (Dish) Category ID</label>
                            <select class="custom-select" name="food_category_id">
                                <option value="" selected="" disabled="">Select Category</option>
                                @php
                                $food_categories = App\Models\FoodCategory::orderBy(
                                'foodcategory',
                                'asc',
                                )->get();
                                @endphp
                                @foreach ($food_categories as $item)
                                <option value="{{ $item->id }}">{{ $item->foodcategory }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div> --}}



                    </div>
                    <!-- /row-->

                    <!-- /row-->



                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone *</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Web site (Optional)</label>
                                <input type="text" class="form-control" name="website">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email </label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                    </div>
                    <!-- /row-->
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>BTW (VAT) Nr. </label>
                                <input type="text" class="form-control" name="btw">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Facebook link (Optional)</label>
                                <input type="text" class="form-control" name="facebook">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Twitter link (Optional)</label>
                                <input type="text" class="form-control" name="twitter">
                            </div>
                        </div>

                    </div>


            </div>
            <!-- /box_general-->
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Location</h2>
                </div>


                <div class="row">

                    <div class="col-md-6">
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address">
                        </div>
                    </div>

                    <!-- ///////////////////// Post Code //////////////////////////////////////// -->
                    <div class="col-md-3 center">
                        <div class="form-group">

                            <label>Select Postcode</label>
                            <select class="custom-select" name="postcode">
                                <option value="" selected="" disabled="">Select Postcode</option>
                                @php
                                    $city_postcodes = App\Models\CityPostcode::orderBy('postcode', 'asc')->get();
                                @endphp
                                @foreach ($city_postcodes as $item)
                                    <option value="{{ $item->postcode }}">{{ $item->postcode }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    {{-- <div class="col-md-2 center">
                    <div class="form-group">
                        <label>Postcode Id</label>
                        <select class="custom-select" name="postcode_id">
                            <option value="" selected="" disabled="">Select Postcode Id </option>
                            @php
                            $city_postcodes = App\Models\CityPostcode::orderBy('postcode', 'asc')->get();
                            @endphp
                            @foreach ($city_postcodes as $item)
                            <option value="{{ $item->id }}">{{ $item->postcode }}</option>
                            @endforeach
                        </select>
                    </div>
                </div> --}}

                    <!--  /////////////////////////// City //////////////////////////////////////////// -->


                    <div class="col-md-3 center">
                        <div class="form-group">
                            <label>Select City</label>
                            <select class="custom-select" name="city">
                                <option value="" selected="" disabled="">Select City</option>
                                @php
                                    $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                                @endphp
                                @foreach ($city_postcodes as $item)
                                    <option value="{{ $item->city }}">{{ $item->city }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>


                    {{-- <div class="col-md-2 center">
                    <div class="form-group">
                        <label>City Id</label>
                        <select class="custom-select" name="city_id">
                            <option value="" selected="" disabled="">Select City Id </option>
                            @php
                            $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                            @endphp

                            @foreach ($city_postcodes as $item)
                            <option value="{{ $item->id }}">{{ $item->city }}</option>
                            @endforeach
                        </select>
                    </div>
                </div> --}}



                </div>
                <!-- /row-->
            </div>








            <!--  ======================== Other Info ================ -->


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="bi bi-truck"></i>Take Away / Delivery Time Slot</h2>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <h6>Opening Hour</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_start_time" class="form-control"
                                                    placeholder="Opening Time">
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <h6>Delivery Slot Interval</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_gap" class="form-control"
                                                    placeholder="Interval Time">
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <h6>Closing Time</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_end_time" class="form-control"
                                                    placeholder="Closing Time">
                                            </div>
                                        </div>


                                        <div class="col-md-2">


                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
                <!-- /row-->
            </div>
            <!-- /box_general-->


            <!-- /////////////////// Preparation Time //////////////////////////// -->


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="bi bi-alarm"></i>Preparation & Delivery Time</h2>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-3">
                                            <h6>Preparation Time</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="preparationtime">
                                                    <option selected>Select Preparation Time</option>
                                                    <option value="15:00 min">15:00 min</option>
                                                    <option value="20:00 min">20:00 min</option>
                                                    <option value="25:00 min">25:00 min</option>
                                                    <option value="30:00 min">30:00 min</option>
                                                    <option value="40:00 min">40:00 min</option>
                                                    <option value="45:00 min">45:00 min</option>
                                                    <option value="50:00 min">50:00 min</option>
                                                    <option value="60:00 min">60:00 min</option>
                                                </select>
                                            </div>
                                        </div>





                                        <div class="col-md-3">
                                            <h6>Delivery Time</h6>
                                            <div class="form-group">
                                                <select class="custom-select" name="deliverytime">
                                                    <option selected>Select Delivery Time</option>
                                                    <option value="15:00 min">15:00 min</option>
                                                    <option value="20:00 min">20:00 min</option>
                                                    <option value="25:00 min">25:00 min</option>
                                                    <option value="30:00 min">30:00 min</option>
                                                    <option value="40:00 min">40:00 min</option>
                                                    <option value="45:00 min">45:00 min</option>
                                                    <option value="50:00 min">50:00 min</option>
                                                    <option value="60:00 min">60:00 min</option>
                                                </select>

                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                            <h6>Minimum Order</h6>
                                            <div class="form-group">
                                                <select class="custom-select" name="minimumorder">
                                                    <option selected>Select Minimum Order</option>
                                                    <option value="10.00 ">15.00 €</option>
                                                    <option value="20">20.00 €</option>
                                                    <option value="25">25.00 €</option>
                                                    <option value="30">30.00 €</option>

                                                </select>

                                            </div>
                                        </div>



                                    </div>
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
                <!-- /row-->
            </div>

            <!-- ///////////////////////////// Preparation Time End //////////////////////////////////////// -->

            <!-- ///////////////////////////// Other Details Begins //////////////////////////////////////// -->


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="bi bi-box-arrow-in-down-right"></i>Other Details</h2>
                </div>
                <div class="row">
                    <div class="col-md-12">

                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">

                                        <div class="col-md-4">
                                            <label class="form-label">Delivery Distance</label>
                                            <input placeholder="Enter Delivery Distance In KM" name="delivery_distance"
                                                class="form-control" type="number">
                                        </div>

                                        <div class="col-md-2">
                                            <h6>Deliver By</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="deliverby">
                                                    <option selected>Deliver By</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="Merchant">Merchant</option>
                                                </select>

                                            </div>
                                        </div>



                                        <div class="col-md-4">
                                            <h6>Serve Type (Restaurant / Take Away / Delivery)</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="serves">
                                                    <option selected>Service By</option>
                                                    <option value="Take Away">Take Away</option>
                                                    <option value="Delivery">Delivery </option>
                                                    <option value="Take Away & Delivery">Take Away & Delivery </option>
                                                    <option value="Restaurant & Delivery">Restaurant & Delivery </option>
                                                    <option value="Restaurant">Restaurant</option>
                                                    <option value="Restaurant & Take Away">Restaurant & Take Away </option>
                                                    <option value="Restaurant, Take Away & Delivery">Restaurant, Take Away
                                                        & Delivery </option>

                                                </select>

                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <h6>Is Popular ? </h6>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="ispopular"
                                                    id="Yes" value="1">
                                                <label class="form-check-label" for="Yes">Yes</label>
                                            </div>

                                        </div>


                                        <div class="col-md-2">
                                            <h6>Discount</h6>
                                            <div class="form-group">
                                                <input type="text" name="discount" class="form-control"
                                                    placeholder="Discount">
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <h6>Delivery Discount</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                    placeholder="Delivery Discount" name="delivery_discount_percentage">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <h6>Takeaway Discount</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                    placeholder="Takeaway Discount" name="takeaway_discount_percentage">
                                            </div>
                                        </div>

                                        <div class="col-md-2">
                                            <h6>Status </h6>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status"
                                                    id="Active" value="1">
                                                <label class="form-check-label" for="Active">Active</label>
                                            </div>
                                        </div>



                                    </div>
                                </td>
                            </tr>
                        </table>

                    </div>
                </div>
                <!-- /row-->
            </div>

            <!------------------------------- Other Details Ends -------------------------------- -->

            <!------------------------------- Image Upload Begins  -------------------------------- -->
            <div class="box_general padding_bottom">
                <div class="header_box version_2">



                    <div class="row">
                        <div class="col-md-5 center">
                            <div class="form-group">
                                <label class="form-label">Restaurant Thumbnail Image Upload </label>

                                <input type="file" name="res_image" class="form-control"
                                    onChange="mainThamUrl(this)">
                            </div>
                            <img src="" id="mainThmb">

                        </div>


                        <div class="col-md-1 center">
                            <div class="form-group">
                            </div>
                        </div>


                        <div class="col-md-5 center">
                            <div class="form-group">
                                <label class="form-label">Restaurant Banner Image </label>
                                <input type="file" name="res_bannerimage" class="form-control"
                                    onChange="bannermainThamUrl(this)">
                            </div>
                            <img src="" id="bannermainThmb">
                        </div>



                    </div>
                </div>
            </div>



            <div class="text-xs-right">
                <button class="btn_1 medium" type="submit">Save</button>
            </div>
            <!-- <p><a href="#0" class="btn_1 medium">Save</a></p> -->
            </form>
        </div>

        <!-- /.container-fluid-->
    </div>








    <script type="text/javascript">
        function mainThamUrl(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainThmb').attr('src', e.target.result).width(100).height(100);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>



    <script type="text/javascript">
        function bannermainThamUrl(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#bannermainThmb').attr('src', e.target.result).width(100).height(100);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection
