@extends('seller.seller_master')
@section('seller')
    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Product listing</li>
            </ol>

            <div class="col-12">
                <p class="align-right">
                    <button class="btn btn-success"><a href="{{ route('seller.dashboard.restaurant') }}" class="text-white">Basic
                            Info</a></button>
                    <button class="btn btn-info"><a href="{{ route('viewproducts') }}" class="text-white">Total Products
                            {{ count($products) }} </a></button>
                </p>
               
            </div>

            @if (session('success'))
                <div class="alert alert-success alert-dismissible face show" role="alert">
                    <strong> {{ session('success') }} </strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif

            <div class="box_general padding_bottom">
                <div class="header_box version_2 d-flex justify-content-between">
                    <h2><i class="fa fa-product-hunt"></i>Products List</h2>
                    <a href="{{route('seller.dashboard.product.create')}}" class="btn btn-success"><i class="fa fa-solid fa-plus"></i>Add Product</a>
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                            <label>Product List</label>

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i>Product Table
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 60px;">Models Nr. </th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Position: activate to sort column ascending"
                                                        style="width: 150px;">Product Name</th>

                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Office: activate to sort column ascending"
                                                        style="width: 40px;">Price</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Age: activate to sort column ascending"
                                                        style="width: 40px;">% Price</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 100px;">Size</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 145.922px;">Image</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 145.922px;">Status</th>
                                                    <th class="sorting" tabindex="0" aria-controls="example1"
                                                        rowspan="1" colspan="1"
                                                        aria-label="Salary: activate to sort column ascending"
                                                        style="width: 150px;">More...</th>
                                                </tr>
                                            </thead>

                                            <tbody>

                                                @foreach ($products as $item)
                                                    <tr role="row" class="odd">
                                                        <td class="sorting_1">{{ $item->model_nr }}</td>
                                                        <td>{{ $item->product_name_en }}</td>
                                                        <td>{{ $item->selling_price }}</td>
                                                        <td>
                                                            @if ($item->discount_price == null)
                                                                <span class="badge badge-pill badge-danger">No
                                                                    Discount</span>
                                                            @else
                                                                @php
                                                                    $amount = $item->selling_price - $item->discount_price;
                                                                    $discount = ($amount / $item->selling_price) * 100;
                                                                @endphp
                                                                <span
                                                                    class="badge badge-pill badge-danger">{{ round($discount) }}
                                                                    %</span>
                                                            @endif
                                                        </td>

                                                        <td>{{ $item->product_size_en }}</td>
                                                        <td><img src="{{ asset($item->product_thambnail) }}"
                                                                style="width:50px; height:50px;"> </td>
                                                        <td>
                                                            @if ($item->status == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            <a href="{{ route('seller.dashboard.product.edit', $item->id) }}"
                                                                class="btn btn-info" title="Edit Data"><i
                                                                    class="fa fa-pencil"></i> </a>
                                                            <a href="{{ route('seller.dashboard.product.delete', $item->id) }}"
                                                                class="btn btn-danger" title="Delete Data"
                                                                id="delete"> <i class="fa fa-trash"></i></a>
                                                            <a href="{{ route('seller.dashboard.product.edit', $item->id) }}"
                                                                class="btn btn-primary" title="Product Details Data"><i
                                                                    class="fa fa-eye"></i> </a>

                                                            @if ($item->status == 1)
                                                                <a href="{{ route('seller.dashboard.product.inactive', $item->id) }}"
                                                                    class="btn btn-danger" title="InActive Now"><i
                                                                        class="fa fa-arrow-down"></i> </a>
                                                            @else
                                                                <a href="{{ route('seller.dashboard.product.active', $item->id) }}"
                                                                    class="btn btn-success" title="Active Now"><i
                                                                        class="fa fa-arrow-up"></i> </a>
                                                            @endif

                                                        </td>
                                                @endforeach
                                                </tr>

                                        </table>
                                    </div>
                                    {!! $products->links() !!}
                                </div>
                                <div class="card-footer small text-muted">Last Updated at</div>
                            </div>

                        </div>
                    </div>
                @endsection
