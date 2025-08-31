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


            <div class="col-12" >
	<p class="align-right">
<button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
<button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
<button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>  
<button class="btn btn-danger" ><a href="{{ route('form.new') }}" class="text-white">Delivery Postcodes </a></button>  
</p>


</div>

            <div class="col-md-4">
                <div class="form-group">
                                
                    <form method="POST" action="{{ route('coupon.update',$coupons->id) }}">
                        @csrf
                        <input type="hidden" name="id" value="{{ $coupons->id }}">
                        
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Edit Coupon</h2>
                                    </div>
                                                                        
                                        <div class="row">
                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Id</label>
                                                    <input type="text" name="restaurant_id" class="form-control" value="{{ $coupons->restaurant_id }}">
                                                </div>
                                            </div>
                                        
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <input type="text" name="restaurant_name" class="form-control" value="{{ $coupons->restaurant_name }}">
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Name</label>
                                                    <input type="text" name="coupon_name" class="form-control" value="{{ $coupons->coupon_name }}">
                                                </div>
                                            </div>
                                       
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Discount</label>
                                                    <input type="text" name="coupon_discount" class="form-control" value="{{ $coupons->coupon_discount }}">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Coupon Validity</label>
                                                    <input type="date" name="coupon_validity" class="form-control" min="{{Carbon\Carbon::now()->format('Y-m-d') }}" value="{{ $coupons->coupon_validity }}">
                                                </div>
                                            </div>

                                           
                                            
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Update Coupon</button>
                                            </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>

               








@endsection