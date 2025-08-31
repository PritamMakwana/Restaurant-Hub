@extends('seller.seller_master')
@section('seller')
<div class="content-wrapper">
    <div class="container-fluid">
        <form method="POST" action="{{ route('seller.update.profile') }}" enctype="multipart/form-data">
            <div class="box_general padding_bottom mt-5">
                <div class="header_box version_2">
                    <h2><i class="fa fa-file"></i>Seller Profile</h2>
                </div>
                @csrf
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label class="form-label">Customer Minimum Orders For COD:</label>
                            <input value="{{ auth()->guard('seller')->user()->minimum_orders_for_cod }}" type="number" placeholder="Enter Minimum Orders Count After Which Customers can Place COD" name="customer_minimum_orders_for_cod" class="form-control">
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-xs-right">
                <button class="btn_1 medium" type="submit">Save</button>
            </div>
        </form>
    </div>
</div>
@endsection