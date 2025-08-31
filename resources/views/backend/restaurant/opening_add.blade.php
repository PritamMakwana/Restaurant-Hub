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


        @if ($errors ->any())
        <ul class="alertalert-warning">
            @foreach ($errors->all() as $error)
            <li>{{ $error }} </li>
            @endforeach
        </ul>
        @endif
        @if (!checkAccess('open.store'))
        <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please consult with
            your administrator if you require access.</p>
        @endif

        <form method="POST" action="{{ route('open.store') }} ">
            @csrf



            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-clock-o"></i>Payment and Commission Details</h2>
                </div>



                <div class="row">




                    <div class="col-md-3 center">
                        <div class="form-group">
                            @php
                            $restaurants = App\Models\Restaurant::orderBy('restaurantname','asc')->get();
                            @endphp
                            <label>Select Restaurant Name</label>
                            <select class="custom-select" name="restaurant_id">
                                <option value="" selected="" disabled="">None</option>
                                @foreach($restaurants as $item)

                                <option value="{{ $item->id }}">{{ $item->restaurantname }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>







                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Select the Payment Method</label>
                            <div class="styled-select">
                                <select name="payment_type">
                                    <option selected="">Select the Payment Method</option>
                                    <option value="Bank Contact">Bank Contact/Credit Card</option>
                                    <option value="Cash on Delivery">Cash on Delivery</option>
                                    <option value="Bank Contact & Cash on Delivery">Bank Contact & Cash on Delivery
                                    </option>
                                </select>
                            </div>
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Admin Commission Fee</label>
                            <input type="text" class="form-control" name="admin_commission">
                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Delivery Commission Fee</label>
                            <input type="text" class="form-control" name="delivery_commission">
                        </div>
                    </div>

                </div>


                <div class="row">

                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Featured Promotion Fee</label>
                            <input type="text" class="form-control" name="featured_promocost">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Special Offer or Discount</label>
                            <input type="text" class="form-control" name="specialoffer_discount">
                        </div>
                    </div>


                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Take Away & Delivery BTW (VAT Amount) </label>
                            <input type="text" class="form-control" name="btw_takeaway_delivery">
                        </div>
                    </div>



                    <div class="col-md-3">
                        <div class="form-group">
                            <label>Restaurant BTW (VAT) Amount</label>
                            <input type="text" class="form-control" name="btw_restaurant">
                        </div>
                    </div>

                </div>
            </div>
    </div>

    <div class="box_general padding_bottom">
        <div class="header_box version_2">
            <h2><i class="fa fa-clock-o"></i>Opening Hours</h2>
        </div>

        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Monday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_monday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_monday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_monday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_monday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Tuesday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_tudesday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_tudesday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_tudesday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_tudesday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Wednesday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_wednesday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_wednesday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_wednesday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_wednesday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Thursday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_thursday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_thursday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_thursday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_thursday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>

        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Friday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_friday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_friday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_friday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_frisday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Saturday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_saturday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_saturday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_saturday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_saturday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>


        <div class="row">
            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>Sunday</h6>
                </label>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing1_sunday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="10:00">10:00</option>
                            <option value="11:00">11:00</option>
                            <option value="12:00">12:00</option>
                            <option value="13:00">13:00</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>

                        </select>
                    </div>
                </div>
            </div>

            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing2_sunday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-sm-1">
                <label for="timing" class="fix_spacing">
                    <h6>and</h6>
                </label>
            </div>



            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing3_sunday">
                            <option value="Opening Time">Opening Time</option>
                            <option value="closed">Closed</option>
                            <option value="14:00">14:00</option>
                            <option value="14:30">14:30</option>
                            <option value="15:00">15:00</option>
                            <option value="15:30">15:30</option>
                            <option value="16:00">16:00</option>
                            <option value="16:30">16:30</option>
                            <option value="17:00">17:00</option>
                            <option value="17:30">16:30</option>
                            <option value="18:00">16:30</option>

                        </select>
                    </div>
                </div>
            </div>


            <div class="col-md-2">
                <div class="form-group">
                    <div class="styled-select">
                        <select name="timing4_sunday">
                            <option value="Closing Time">Closing Time</option>
                            <option value="closed">Closed</option>
                            <option value="17:00">17:00</option>
                            <option value="18:00">18:00</option>
                            <option value="19:00">19:00</option>
                            <option value="20:00">20:00</option>
                            <option value="21:00">21:00</option>
                            <option value="21:30">21:30</option>
                            <option value="22:00">22:00</option>
                            <option value="22:30">22:30</option>
                            <option value="23:00">23:00</option>
                            <option value="23:30">23:30</option>
                            <option value="23:59">23:59</option>

                        </select>
                    </div>
                </div>
            </div>

        </div>


    </div>


    <!--    <a href="#0" class="btn_1 gray add-pricing-list-item"><i class="fa fa-fw fa-plus-circle"></i>Add Item</a>    -->


    <!-- /row-->




    <!------------------------------- Payment Details Begins -------------------------------- -->







    <!------------------------------- Payment Details Begins -------------------------------- -->


    <div class="text-xs-right">
        <input type="submit" class="btn_1 medium" value="Save">
    </div>
    <!-- <p><a href="#0" class="btn_1 medium">Save</a></p> -->




    </form>
</div>








<!-- /.container-fluid-->
</div>




















@endsection