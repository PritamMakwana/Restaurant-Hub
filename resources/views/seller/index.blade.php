@extends('seller.seller_master')
@section('seller')
<!-- Breadcrumbs-->
@if (Session::has('error'))
<br>
<div class="alert alert-danger" role="alert">
    {{ session::get('error') }}
</div>
@endif


<br>
<div class="content-wrapper">
    <div class="container-fluid">

        @if (Session::has('error'))
        <br>
        <div class="alert alert-success" role="alert">
            {{ session::get('error') }}
        </div>
        @endif


        <!-- Breadcrumbs-->
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="#">Dashboard</a>
            </li>
            <li class="breadcrumb-item active">My Dashboard</li>

            <li class="breadcrumb-item active"> </li>

        </ol>
        <!-- Icon Cards-->
        <div class="row">
            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card dashboard text-white bg-primary o-hidden h-100">
                    <div class="card-body">
                        <div class="card-body-icon">
                            <i class="fa fa-fw fa-envelope-open"></i>
                        </div>
                        <div class="mr-5">
                            <h5>Orders Details </h5>

                            <h5><a href="{{ route('seller.manage.orders') }}">New Orders : <span class="badge badge-pill badge-success">{{ $totalNewOrders }}</span></a></h5>
                            <h5><a href="{{ route('seller.manage.orders') }}">Today Orders : <span class="badge badge-pill badge-primary">{{ $todayOrders }}</span></a></h5>
                            <h5><a href="{{ route('seller.manage.orders') }}">Cancelled Orders : <span class="badge badge-pill badge-danger">{{ $totalCancelOrder }}</span></a></h5>


                        </div>
                    </div>
                    <a class="card-footer text-white clearfix small z-1" href="{{ route('seller.manage.orders') }}">
                        <span class="float-left">View Details</span>
                        <span class="float-right">
                            <i class="fa fa-angle-right"></i>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card dashboard text-white bg-warning o-hidden h-100">
                    <div class="card-body">
                        <div class="card-body-icon">
                            <i class="fa fa-fw fa-star"></i>
                        </div>
                        <div class="mr-5">
                            <h5>Total Order : {{ $totalOrders }}</h5>
                            <h5>This Month Order : {{ $thisMonthOrders }}</h5>
                            <h5>This Year Order : {{ $thisYearOrders }}</h5>
                        </div>
                    </div>
                    <a class="card-footer text-white clearfix small z-1" href="{{ route('seller.manage.orders') }}">
                        <span class="float-left">View Details</span>
                        <span class="float-right">
                            <i class="fa fa-angle-right"></i>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card dashboard text-white bg-success o-hidden h-100">
                    <div class="card-body">
                        <div class="card-body-icon">
                            <i class="fa fa-fw fa-calendar-check-o"></i>
                        </div>
                        <div class="mr-5">
                            <h5>Total Restaurants : {{ $totalSellers }}</h5>
                        </div>
                    </div>
                    <a class="card-footer text-white clearfix small z-1" href="{{ route('seller.manage.orders') }}">
                        <span class="float-left">View Details</span>
                        <span class="float-right">
                            <i class="fa fa-angle-right"></i>
                        </span>
                    </a>
                </div>
            </div>
            <div class="col-xl-3 col-sm-6 mb-3">
                <div class="card dashboard text-white bg-danger o-hidden h-100">
                    <div class="card-body">
                        <div class="card-body-icon">
                            <i class="fa fa-fw fa-heart"></i>
                        </div>
                        <div class="mr-5">
                            <h5>Total Earning : EUR {{ $totalEarning }}</h5>

                        </div>
                    </div>
                    <a class="card-footer text-white clearfix small z-1" href="{{ route('seller.manage.orders') }}">
                        <span class="float-left">View Details</span>
                        <span class="float-right">
                            <i class="fa fa-angle-right"></i>
                        </span>
                    </a>
                </div>
            </div>
        </div>
        <!-- /cards -->
        <h2></h2>
        <div class="box_general padding_bottom">
            <div class="header_box version_2">
                <h2><i class="fa fa-bar-chart"></i>Statistic</h2>
            </div>
            <canvas id="myAreaChart" width="100%" height="30" style="margin:45px 0 15px 0;"></canvas>
        </div>
    </div>
    <!-- /.container-fluid-->
</div>
@endsection