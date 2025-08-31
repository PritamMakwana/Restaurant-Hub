@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-5">
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / Riders/ View Rider</a>
                </li>

            </ol>


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>View Rider</h2>
                </div>
                <div class="card-body">

                    <form method="POST" action="{{ route('rider.update', $rider->id) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <div class="main ">
                            <div class="row">
                                <input type="hidden" name="rider_id" value="{{ $rider->id }}">
                                <div class="form-group col-md-6">
                                    <label class="info-title" for="name">Enter your Full Name<span>*</span></label>
                                    <input type="text" class="form-control" name="name" value="{{ $rider->name }}"
                                        id="name" required readonly>
                                    <i class="icon-user_2"></i>
                                    @error('name')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Email<span>*</span></label>
                                    <input type="email" class="form-control" name="email" value="{{ $rider->email }}"
                                        id="email" required readonly>
                                    <i class="icon_mail_alt"></i>
                                    @error('email')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Phone Number</label>
                                    <input type="text" class="form-control" name="phone" value="{{ $rider->phone }}"
                                        id="phone" required readonly>
                                    <i class="icon_mobile"></i>
                                    @error('phone')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="form-group col-md-6">
                                    <label>Address<span></span></label>
                                    <input type="text" class="form-control" name="address" value="{{ $rider->address }}"
                                        id="address" required readonly>
                                    <i class="icon_house_alt"></i>
                                    @error('address_register')
                                        <span class="text-danger" role="alert">
                                            <strong> {{ $message }} </strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-lg-12">

                                </div>
                            </div>
                            <div class="row add_bottom_15">
                                <div class="col-md-6">
                                    <label>Restaurants (Multiple)<span>*</span></label>
                                    <select name="restaurant_id[]" class="form-control restaurant_select"
                                        aria-label="multiple select example" id="restaurant" multiple required>
                                        @foreach ($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}"
                                                {{ in_array($restaurant->id, explode(',', $rider->restaurant_id)) ? 'selected' : '' }}>
                                                {{ $restaurant->restaurantname }} ({{ $restaurant->address }})
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('restaurant_id')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                                <div class="col-md-6">
                                    <label>Commission Type<span>*</span></label>
                                    <select name="commission_type" class="form-control" required>
                                        <option value="restaurant"
                                            {{ $rider->commission_type == 'restaurant' ? 'selected' : '' }}>Restaurant
                                        </option>
                                        <option value="distance"
                                            {{ $rider->commission_type == 'distance' ? 'selected' : '' }}>Distance</option>
                                    </select>
                                    @error('commission_type')
                                        <span class="text-danger" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                            </div>

                            <div class="row add_bottom_15">
                                <div class="col-md-6">
                                    <div class="form-group">

                                        <label>Uploaded License</label>
                                        <br>
                                        @if (Str::endsWith($rider->license, ['.jpg', '.jpeg', '.png', '.gif', '.bmp']))
                                            <img src="{{ asset($rider->license) }}" alt="License Image"
                                                style="width: 100%">
                                        @elseif (Str::endsWith($rider->license, ['.pdf']))
                                            <a href="{{ asset($rider->license) }}" target="_blank">View PDF</a>
                                        @else
                                            Unknown file format
                                        @endif
                                    </div>
                                </div>
                            </div>


                            <button type="submit" class="btn btn-primary">Update</button>

                        </div>
                    </form>

                </div>
            </div>
        @endsection
