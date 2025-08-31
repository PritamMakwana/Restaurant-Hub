@extends('admin.admin_master')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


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





        @if(session('success'))
        <div class="alert alert-success alert-dismissible face show" role="alert">
            <strong> {{ session('success') }} </strong>
            <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
        @endif



        <div class="box_general padding_bottom">
            <div class="header_box version_2">
                <h2><i class="fa fa-map-marker"></i>Delivery Postcodes View</h2>
            </div>


            <div class="row">

                <div class="col-md-8">
                    <div class="form-group">
                        <label>Delivery Postcodes</label>

                        <div class="card mb-3">
                            <div class="card-header">
                                <i class="fa fa-table"></i>Delivery Postcodes Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Restaurant Id</th>
                                                <th>Restaurant Name</th>
                                                <th>Postcode</th>
                                                <th>City</th>
                                                <th>Minimum Order</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>
                                            @php
                                            $delivery_postcodes = App\Models\DeliveryPostcode::all();
                                            @endphp
                                            @foreach($delivery_postcodes as $item)
                                            <tr>
                                                <td>{{ $item->restaurant_id}}</td>
                                                <td>{{ $item->restaurant_name}}</td>
                                                <td>{{ $item->postcode }}</td>
                                                <td>{{ $item->city }}</td>
                                                <td>{{ $item->min_order }}</td>
                                                <td>
                                                    @haveaccess('edit.deliverypostcode')
                                                    <a href="{{ route('edit.deliverypostcode',$item->id) }}"
                                                        class="btn btn-info" title="Edit Data"><i
                                                            class="fa fa-pencil"></i> </a>
                                                    @endhaveaccess
                                                    @haveaccess('delete.deliverypostcode')
                                                    <a href="{{ route('delete.deliverypostcode',$item->id) }}"
                                                        class="btn btn-danger" title="Delete Data" id="delete"> <i
                                                            class="fa fa-trash"></i></a>
                                                    @endhaveaccess
                                                    <a href="" class="btn btn-primary" title="Product Details Data"><i
                                                            class="fa fa-eye"></i> </a>
                                                </td>
                                            </tr>
                                            @endforeach
                                            </tr>

                                    </table>
                                </div>



                            </div>
                            <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                        </div>





                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        @if (!checkAccess('store.deliverypostcode'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                            Please consult with your administrator if you require access.</p>
                        @endif

                        <form method="POST" action="{{ route('store.deliverypostcode') }}"
                            enctype="multipart/form-data">
                            @csrf

                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Adding Delivery PostCodes</h2>
                                </div>


                                <div class="row">


                                    <div class="col-md-12 center">
                                        <div class="form-group">

                                            <label>Select Restaurant Name</label>
                                            <select class="custom-select" name="restaurant_name">
                                                <option value="" selected="" disabled="">None</option>

                                                @php
                                                $restaurants =
                                                App\Models\Restaurant::orderBy('restaurantname','asc')->get();
                                                @endphp
                                                @foreach($restaurants as $item)

                                                <option value="{{ $item->restaurantname }}">{{ $item->restaurantname }}
                                                </option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>



                                    <div class="col-md-12 center">
                                        <div class="form-group">

                                            <label>Restaurant ID</label>
                                            <select class="custom-select" name="restaurant_id">
                                                <option value="" selected="" disabled="">Select as same above selected
                                                    Restaurant</option>

                                                @php
                                                $restaurants =
                                                App\Models\Restaurant::orderBy('restaurantname','asc')->get();
                                                @endphp
                                                @foreach($restaurants as $item)

                                                <option value="{{ $item->id }}">{{ $item->restaurantname }}</option>
                                                @endforeach
                                            </select>

                                        </div>
                                    </div>



                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Enter Delivery Postcode</label>
                                            <input type="text" class="form-control" name="postcode" required>
                                        </div>
                                    </div>



                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Enter City Name</label>
                                            <input type="text" class="form-control" name="city" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Enter Minimum Order</label>
                                            <input type="text" class="form-control" name="min_order" required>
                                        </div>
                                    </div>





                                    <div class="text-xs-right">
                                        <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Add New">
                                    </div>
                                </div>

                            </div>
                    </div>
                </div>

            </div>
            </form>
        </div>






        @endsection