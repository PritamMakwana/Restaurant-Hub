@extends('admin.admin_master')
@section('admin')
    <div class="content-wrapper">
        <div class="container-fluid mt-4">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Edit Merchant</li>
            </ol>
            <div class="col-12">

            </div>
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Seller (Merchant) Edit</h2>
                </div>
                <form method="POST" action="{{ route('seller.update', $seller['id']) }}" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-12">
                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Seller Edit</h2>
                                </div>

                                <div class="row">
                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Merchant Name</label>
                                            <input type="text" class="form-control" name="name"
                                                value="{{ $seller->name }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Merchant Email</label>
                                            <input type="text" class="form-control" name="email"
                                                value="{{ $seller->email }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" class="form-control" name="password"
                                                placeholder="Password">
                                            <i class="icon_mail_alt"></i>
                                        </div>
                                    </div>
                                    @error('password')
                                        <div class="alert alert-danger">{{ $message }}</div>
                                    @enderror

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Password</label>
                                            <input type="password" class="form-control" name="password_confirmation"
                                                placeholder="Confirmed Password">
                                            <i class="icon_mail_alt"></i>
                                        </div>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="form-group">

                                <div class="box_general padding_bottom">
                                    <div class="row">
                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Minimum Orders For COD</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $seller['minimum_orders_for_cod'] }}"
                                                    name="minimum_orders_for_cod">
                                            </div>
                                        </div>
                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Enable COD Payment:</label>
                                                <input type="checkbox" class="form-control"
                                                    {{ $seller['cod_enabled'] == '1' ? 'checked' : '' }} name="cod_enabled">
                                            </div>
                                        </div>
                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Enable Mollie Payment:</label>
                                                <input type="checkbox" class="form-control"
                                                    {{ $seller['mollie_enabled'] == '1' ? 'checked' : '' }}
                                                    name="mollie_enabled">
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Enable Stripe Payment:</label>
                                                <input type="checkbox" class="form-control"
                                                    {{ $seller['stripe_enabled'] == '1' ? 'checked' : '' }}
                                                    name="stripe_enabled">
                                            </div>
                                        </div>

                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>
                    <div class="text-xs-center">
                        <button class="btn_1 medium" type="submit">Update Merchant (Seller)</button>
                    </div>
                </form>

            </div>
        @endsection
