@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper mt-5">
        <div class="container-fluid mt-3">
            @if (Session::has('error'))
                <div class="alert alert-success" role="alert">
                    {{ session::get('error') }}
                </div>
            @endif
            <!-- Breadcrumbs-->
            <ol class="breadcrumb mt-5">
                <li class="breadcrumb-item">
                    <a class="text-secondary" href="{{ route('seller.dashboard') }}">Dashboard</a>
                </li>
                <li class="breadcrumb-item text-primary">Delete Manage Order</li>
            </ol>
            <!-- Icon Cards-->
            <div class="container">

                <div class="box_general pb-3">
                    <div class="header_box">
                        <h2 class="d-inline-block">Delete Order Page</h2>
                    </div>

                    <hr>
                    <h5>Order detail</h5>
                    <div class="table-responsive">
                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th>Order Nr.</th>
                                    <th>Status</th>
                                    <th>Customer Name</th>
                                    <th>Amount</th>
                                    <th>Action</th>

                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderList as $Item)
                                    <tr>
                                        <td>{{ $Item->order_number }}</td>
                                        <td>{{ Str::title(str_replace('_', ' ', $Item->order_status)) }}</td>
                                        <td>{{ $Item->userable->name }}</td>
                                        <td>{{ $Item->amount }}</td>
                                        <td>
                                            <a href="{{ route('seller.delete.orders', $Item->id) }}" class="btn btn-danger"
                                                title="Delete Data" id="delete"> <i class="fa fa-trash"></i></a>
                                            <a href="{{ route('seller.order.full.details', $Item->id) }}"
                                                class="btn btn-primary" title="Order View"><i class="fa fa-eye"></i> </a>
                                        </td>

                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- /total_order-->
                </div>
            </div>
        </div>
    </div>
    </div>
@endsection
