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


            <div class="col-12" >
                <p class="align-right">
                    <button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
                    <button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
                    <button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>  
                </p>
            </div>


            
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
                    <h2><i class="fa fa-map-marker"></i>Coupon List</h2>
                </div>
                                
                <div class="row">
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Coupon</label>
                            
                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i>Coupon Table</div>
                                    <div class="card-body">
                                    <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                    <tr>
                                    
                                    <th>Restaurant Name </th>
                                    <th>Coupon Name </th>
                                    <th>Coupon Discount</th>
                                    <th>Validity</th>
                                    <th>Status</th>
                                    <th>Status on/off</th>
                                    <th>Action</th>
                                    </tr>
                                    </thead>
                                
                                <tbody>

              @foreach($coupons as $item)

                <tr>
                  
                <td>{{ $item->restaurant_name }}</td>  
                <td>{{ $item->coupon_name }}</td>
                  <td>{{ $item->coupon_discount }}%</td>
                  <td>
                        {{Carbon\Carbon::parse($item->coupon_validity)->format('D, d F, Y') }}
                    </td>
                  <td>
                    @if($item->coupon_validity >= Carbon\Carbon::now()->format('Y-m-d'))
                        <span class="badge badge-pill badge-success">'Valid'</span>
                        @else
                        <span class="badge badge-pill badge-danger">Invalid</span>
                        @endif
                    </td>
                <td>
                        @if($item->status == 1)
                        <span class="badge badge-pill badge-success">Active </span>
                        @else
                        <span class="badge badge-pill badge-danger"> InActive</span>
                        @endif

                </td>

                    <td width="160px">
                        <a href="{{ route('coupon.edit',$item->id) }}" class="btn btn-info" title="Edit Data"><i class="fa fa-pencil"></i> </a>
                        <a href="{{ route('coupon.delete',$item->id) }}" class="btn btn-danger" title="Delete Data" id="delete"> <i class="fa fa-trash"></i></a>
                        @if($item->status == 1)
                        <a href="{{ route('coupon.inactive',$item->id) }}" class="btn btn-danger" title="InActive Now"><i class="fa fa-arrow-down"></i> </a>
                        @else
                        <a href="{{ route('coupon.active',$item->id) }}" class="btn btn-success" title="Active Now"><i class="fa fa-arrow-up"></i> </a>
                        @endif

                    </td>
                   
                </tr>
                @endforeach                                                                   
                
            </table>
          </div>
          

        </div>
        <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
      </div>

<!-- ///////////////////////////////// ADD Cupon Part /////////////////////////////////////////////////// -->
            </div>
                </div>
                    
                        <div class="col-md-4">
                            <div class="form-group">
                                
                                <form method="POST" action="{{ route('coupon.store') }}">
                                @csrf
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add Coupons</h2>
                                    </div>
                                                                       
                                        <div class="row">
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <select class="custom-select" name="restaurant_id">
                                                    <option value="" selected="" disabled="">Select Restaurant Name</option>
                                                       @foreach($restaurants as $item)
                                                        
                                                        <option value="{{ $item->id }}">{{ $item->restaurantname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>

                                            <div class="row">
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <select class="custom-select" name="restaurant_name">
                                                    <option value="" selected="" disabled="">Select Restaurant Name</option>
                                                       @foreach($restaurants as $item)
                                                        
                                                        <option value="{{ $item->restaurantname }}">{{ $item->restaurantname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>


                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Name</label>
                                                    <input type="text" name="coupon_name" class="form-control">
                                                </div>
                                            </div>
                                                                                    
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Discount(%)</label>
                                                    <input type="text" name="coupon_discount" class="form-control">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Valitity Date</label>
                                                    <input type="date" name="coupon_validity" class="form-control" min="{{Carbon\Carbon::now()->format('Y-m-d') }}">
                                                </div>
                                            </div>
                                            
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Add Coupon</button>
                                            </div>
                                        </div>
                
                                </div>
                            </div>
                        </div>
                        
                        </div>
                    </form>
                </div>

@endsection