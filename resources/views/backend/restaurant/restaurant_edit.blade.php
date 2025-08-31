@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>



    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- ///////////////////////// Breadcrumbs ////////////////////////////////////// -->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>


            <div class="col-12">
                <p class="align-right">
                    <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                            Info</a></button>
                    <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                        </a></button>
                </p>


            </div>


            <!-- ///////////////////////// Basci Info  ////////////////////////////////////// -->

            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-file"></i>Basic info</h2>
                </div>


                <form method="POST" action="{{ route('restaurant.update', $restaurant->id) }}"
                    enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $restaurant->id }}">
                    <!-- <input type="hidden" name="old_image" value="{{ $restaurant->restaurant_image }}"> -->

                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Merchant Name * </label>
                                <input type="text" class="form-control" name="ownername"
                                    value="{{ $restaurant->ownername }}" required>
                                <!-- Validation Eroor display -->
                                @error('owner_name')
                                    <span class="text-danger">{{ $message }} </span>
                                @enderror
                            </div>
                        </div>


                        {{-- <div class="col-md-4 center">
                            <div class="form-group">

                                <label>Select Merchant (Seller ID) </label>
                                <input type="text" class="form-control" name="ownerid"
                                    value="{{ $restaurant->seller_id }}" required>
                            </div>

                        </div> --}}

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Restaurant Name * </label>
                                <input type="text" class="form-control" name="restaurantname"
                                    value="{{ $restaurant->restaurantname }}" required>
                                <!-- @error('restaurant_name')
        <span class="text-danger">{{ $message }} </span>
    @enderror -->
                            </div>
                        </div>


                        {{-- <div class="col-md-4 center">
                            <div class="form-group">
                                @php
                                    $food_categories = App\Models\FoodCategory::orderBy('foodcategory', 'asc')->get();
                                @endphp
                                <label>Select Food (Dish) Category ID</label>
                                <select class="custom-select" name="food_category_id">
                                    @foreach ($food_categories as $item)
                                        <option {{ $item->id == $restaurant->food_category_id ? 'selected' : '' }}
                                            value="{{ $item->id }}">{{ $item->foodcategory }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div> --}}


                        <div class="col-md-4 center">
                            <div class="form-group">
                                @php
                                    $food_categories = App\Models\FoodCategory::orderBy('foodcategory', 'asc')->get();
                                @endphp
                                <label>Select Food (Dish) Category</label>
                                <select class="custom-select" name="category">
                                    @foreach ($food_categories as $item)
                                        <option {{ $item->id == $restaurant->category ? 'selected' : '' }}
                                            value="{{ $item->id }}">{{ $item->foodcategory }}</option>
                                    @endforeach
                                </select>
                            </div>

                        </div>
                    </div>
                    <!-- /row-->


                    <div class="row">
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Phone *</label>
                                <input type="text" class="form-control" name="phone" value="{{ $restaurant->phone }}"
                                    required>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Web site (Optional)</label>
                                <input type="text" class="form-control" name="website"
                                    value="{{ $restaurant->website }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Email </label>
                                <input type="email" class="form-control" name="email" value="{{ $restaurant->email }}">
                            </div>
                        </div>
                    </div>
                    <!-- /row-->
                    <div class="row">

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>BTW (VAT) Nr. </label>
                                <input type="text" class="form-control" name="btw" value="{{ $restaurant->btw }}">
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Facebook link (Optional)</label>
                                <input type="text" class="form-control" name="facebook"
                                    value="{{ $restaurant->facebook }}">
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-group">
                                <label>Twitter link (Optional)</label>
                                <input type="text" class="form-control" name="twitter"
                                    value="{{ $restaurant->twitter }}">
                            </div>
                        </div>

                    </div>
                    <!-- /row-->
            </div>

            <!-- ///////////////////////// lOCATION BEGINS ////////////////////////////////////// -->

            <!-- /box_general-->
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Location</h2>
                </div>


                <div class="row">

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" value="{{ $restaurant->address }}">
                        </div>
                    </div>


                    <div class="col-md-2 center">
                        <div class="form-group">

                            @php
                                $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                            @endphp
                            <label>Select Postcode</label>
                            <select class="custom-select" name="postcode">
                                <option value="{{ $restaurant->postcode }}" selected>{{ $restaurant->postcode }}</option>
                                @foreach ($city_postcodes as $item)
                                    <option value="{{ $item->id }}">{{ $item->postcode }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>



                    {{-- <div class="col-md-2 center">
                        <div class="form-group">
                            @php
                                $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                            @endphp
                            <label>Postcode Id</label>
                            <input type="text" class="form-control" name="postcode_id"
                                value="{{ $restaurant->postcode_id }}" required>
                        </div>
                    </div> --}}



                    <div class="col-md-2 center">
                        <div class="form-group">
                            @php
                                $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                            @endphp
                            <label>Select City</label>
                            <select class="custom-select" name="city">
                                @foreach ($city_postcodes as $item)
                                    <option {{ $restaurant->city == $item->id ? 'selected' : '' }}
                                        value="{{ $item->id }}">{{ $item->city }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>



                    {{-- <div class="col-md-2 center">
                        <div class="form-group">
                            @php
                                $city_postcodes = App\Models\CityPostcode::orderBy('city', 'asc')->get();
                            @endphp
                            <label>City Id</label>
                            <select class="custom-select" name="city_id">
                                @foreach ($city_postcodes as $item)
                                    <option {{ $restaurant->city_id == $item->id ? 'selected' : '' }}
                                        value="{{ $item->id }}">{{ $item->city }}</option>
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
                                                    placeholder="Opening Time"
                                                    value="{{ $restaurant->delivery_start_time }}">
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                            <h6>Delivery Slot Interval</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_gap" class="form-control"
                                                    placeholder="Interval Time" value="{{ $restaurant->delivery_gap }}">
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                            <h6>Closing Time</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_end_time" class="form-control"
                                                    placeholder="Closing Time"
                                                    value="{{ $restaurant->delivery_end_time }}">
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
                                                    <option selected>{{ $restaurant->preparationtime }}</option>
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
                                                    <option selected>{{ $restaurant->deliverytime }}</option>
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
                                                    <option selected>{{ $restaurant->minimumorder }}</option>
                                                    <option value="10.00 ">15.00 min</option>
                                                    <option value="20.00 min">20.00 min</option>
                                                    <option value="25.00 min">25.00 min</option>
                                                    <option value="30.00 min">30.00 min</option>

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
                                            <input value="{{ $restaurant->delivery_distance }}"
                                                placeholder="Enter Delivery Distance In KM" name="delivery_distance"
                                                class="form-control" type="number">
                                        </div>

                                        <div class="col-md-2">
                                            <h6>Deliver By</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="deliverby">
                                                    <option selected>{{ $restaurant->deliverby }}</option>
                                                    <option value="Admin">Admin</option>
                                                    <option value="Merchant">Merchant</option>
                                                </select>

                                            </div>
                                        </div>



                                        <div class="col-md-4">
                                            <h6>Serve Type (Restaurant / Take Away / Delivery</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="serves">
                                                    <option selected>{{ $restaurant->serves }}</option>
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
                                                <input {{ $restaurant->ispopular == '1' ? 'checked' : '' }}
                                                    class="form-check-input" type="radio" name="ispopular"
                                                    id="Yes" value="{{ $restaurant->ispopular }}">
                                                <label class="form-check-label" for="Yes">Yes</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input {{ $restaurant->ispopular == '0' ? 'checked' : '' }}
                                                    class="form-check-input" type="radio" name="ispopular"
                                                    id="No" value="{{ $restaurant->ispopular }}">
                                                <label class="form-check-label" for="No">No</label>
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <h6>Discount</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control" placeholder="Discount"
                                                    name="discount" value="{{ $restaurant->discount }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <h6>Delivery Discount</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                    placeholder="Delivery Discount" name="delivery_discount_percentage"
                                                    value="{{ $restaurant->delivery_discount_percentage }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <h6>Takeaway Discount</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control"
                                                    placeholder="Takeaway Discount" name="takeaway_discount_percentage"
                                                    value="{{ $restaurant->takeaway_discount_percentage }}">
                                            </div>
                                        </div>
                                        <div class="col-md-2">
                                            <h6>Status </h6>
                                            <div class="form-check form-check-inline">
                                                <input {{ $restaurant->status == '1' ? 'checked' : '' }}
                                                    class="form-check-input" type="radio" name="status"
                                                    id="Active" value="{{ $restaurant->status }}">
                                                <label class="form-check-label" for="Active">Active</label>
                                            </div>
                                            <div class="form-check form-check-inline">
                                                <input {{ $restaurant->status == '0' ? 'checked' : '' }}
                                                    class="form-check-input" type="radio" name="status"
                                                    id="Passive" value="{{ $restaurant->status }}">
                                                <label class="form-check-label" for="Passive">Passive</label>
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

                                <input type="file" name="res_image" class="form-control" onChange="mainThamUrl(this)"
                                    value="{{ $restaurant->res_image }}">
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
                                    onChange="bannermainThamUrl(this)"
                                    value="{{ $restaurant->res_bannerimage }}>
                                                        </div>
                                                        <img src=""
                                    id=" bannermainThmb">
                            </div>



                        </div>
                    </div>
                </div>



                <!------------------------------- Payment Details Begins -------------------------------- -->


                <div class="text-xs-right">
                    <button class="btn_1 medium" type="submit">Update</button>
                </div>
                <!-- <p><a href="#0" class="btn_1 medium">Save</a></p> -->
                </form>
            </div>
            <!-- /.container-fluid-->
        </div>
    @endsection
