@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard / </a>
            </li>
            <li class="breadcrumb-item active">Add listing</li>
        </ol>


        {{-- <div class="col-12">
            <p class="align-right">
                <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                        Info</a></button>
                <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                    </a></button>
                <button class="btn btn-danger"><a href="{{ route('add.otherdetails') }}" class="text-white">Other
                        Details </a></button>
            </p>
        </div> --}}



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
                <h2><i class="fa fa-map-marker"></i>Gift Card</h2>
            </div>

            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Gift Card</label>

                        <div class="card mb-3">
                            <div class="card-header">
                                <i class="fa fa-table"></i>Gift Card Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Gift Card Name </th>
                                                <th>Amount</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach($giftCards as $item)

                                            <tr>

                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->amount }}</td>
                                                <td>
                                                    @if($item->status == 1)
                                                    <span class="badge badge-pill badge-success">Active </span>
                                                    @else
                                                    <span class="badge badge-pill badge-danger"> InActive</span>
                                                    @endif

                                                </td>

                                                <td width="160px">
                                                    @haveaccess('admin.gift.card.edit')
                                                    <a href="{{ route('admin.gift.card.edit',$item->id) }}"
                                                        class="btn btn-info" title="Edit Data"><i
                                                            class="fa fa-pencil"></i> </a>
                                                    @endhaveaccess

                                                    @haveaccess('admin.gift.card.delete')
                                                    <a href="{{ route('admin.gift.card.delete',$item->id) }}"
                                                        class="btn btn-danger" title="Delete Data" id="delete"> <i
                                                            class="fa fa-trash"></i></a>
                                                    @endhaveaccess
                                                    {{-- @if($item->status == 1)
                                                    <a href="{{ route('coupon.inactive',$item->id) }}"
                                                        class="btn btn-danger" title="InActive Now"><i
                                                            class="fa fa-arrow-down"></i> </a>
                                                    @else
                                                    <a href="{{ route('coupon.active',$item->id) }}"
                                                        class="btn btn-success" title="Active Now"><i
                                                            class="fa fa-arrow-up"></i> </a>
                                                    @endif --}}

                                                </td>

                                            </tr>
                                            @endforeach

                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- ///////////////////////////////// ADD Cupon Part /////////////////////////////////////////////////// -->
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        @if (!checkAccess('admin.gift.card.store'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                            Please consult with your administrator if you require access.</p>
                        @endif
                        <form method="POST" action="{{ route('admin.gift.card.store') }}">
                            @csrf

                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Add Gift Card</h2>
                                </div>

                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="form-group">
                                            <label>Restaurant Name</label>
                                            <select class="custom-select" multiple name="restaurant_id[]">
                                                <option value="" selected="" disabled="">Choose Restaurant Name</option>
                                                @foreach($restaurants as $item)

                                                <option value="{{ $item->id }}">{{ $item->restaurantname }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Gift Card Name</label>
                                            <input type="text" name="name" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Gift Card Amount</label>
                                            <input type="text" name="amount" class="form-control">
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Coupon Status</label>
                                            <select class="custom-select" name="status">
                                                <option value="" selected="" disabled="">Choose Status</option>
                                                <option value="1">Active</option>
                                                <option value="0">InActive</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="text-xs-center">
                                        <button class="btn_1 medium" type="submit">Add Gift Card</button>
                                    </div>

                                </div>
                            </div>
                    </div>

                </div>
                </form>
            </div>

            @endsection