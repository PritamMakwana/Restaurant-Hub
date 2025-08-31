@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper mt-5">
    <div class="container-fluid mt-5">
        <div class="card">
            <div class="card-header justify-content-between">
                Promotions
                <button data-toggle="modal" data-target="#addCouponModal" class="btn btn-primary float-right">Add Coupon</button>
            </div>
            <div class="card-body">
                <table class="table table-bordered">
                    <thead>
                        <tr>
                            <th scope="col">ID</th>
                            <th scope="col">Restaurant</th>
                            <th scope="col">Name</th>
                            <th scope="col">Code</th>
                            <th scope="col">Description</th>
                            <th scope="col">Percent OFF</th>
                            <th scope="col">Uses Limit</th>
                            <th scope="col">Total Uses</th>
                            <th scope="col">Status</th>
                            <th scope="col">Validity</th>
                            <th scope="col">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($coupons as $coupon)
                        <tr>
                            <td>{{ $coupon['id'] }}</td>
                            <td>{{ ucwords($coupon['coupon_restaurant']) }}</td>
                            <td>{{ $coupon['coupon_name'] }}</td>
                            <td>{{ $coupon['coupon_code'] }}</td>
                            <td>{{ $coupon['coupon_description'] }}</td>
                            <td>{{ $coupon['percent_off'] }}</td>
                            <td>{{ $coupon['uses_limit'] }}</td>
                            <td>{{ $coupon['total_uses'] }}</td>
                            <td>{{ $coupon['coupon_status'] }}</td>
                            <td>{{ $coupon['coupon_validity'] }}</td>
                            <td class="d-flex">
                                <button data-coupon-id="{{ $coupon['id'] }}" class="btn btn-primary coupon-edit mr-2"><i class="fa fa-pencil"></i></button>
                                <button data-coupon-id="{{ $coupon['id'] }}" class="btn btn-danger coupon-delete"><i class="fa fa-trash"></i></button>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@include('admin.promotions.componenets.createModal')
@include('admin.promotions.componenets.editModal')
@include('admin.promotions.componenets.scriptVariables')
@endsection