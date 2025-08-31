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


        <div class="col-12">
            <p class="align-right">
                <!-- <button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
<button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
<button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>  
<button class="btn btn-danger" ><a href="{{ route('form.new') }}" class="text-white">Delivery Postcodes </a></button>   -->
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



        <div class="col-md-12">
            <div class="form-group">




                <div class="box_general padding_bottom">
                    <div class="header_box version_2">
                        <h2><i class="fa fa-map-marker"></i>Import/Export Delivery Post Code</h2>
                    </div>



                    <section style="padding-to:60px;">
                        <div class="container">
                            <div class="row">
                                <div class="col-md-8 offset-md-2">
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Importing Deliverypostcode<h4>
                                        </div>
                                        <div class="card-body">
                                            @if (!checkAccess('deliverypostcode.import'))
                                            <p class="text-danger">Access Restricted: Your current permissions do not
                                                allow this action. Please consult with your administrator if you require
                                                access.</p>
                                            @endif
                                            <form method="POST" action="{{ route('deliverypostcode.import') }}"
                                                enctype="multipart/form-data">
                                                @csrf

                                                <div class="form-group">
                                                    <label for="title">Choose Excel File </label>
                                                    <input type="file" name="file" class="form-control" />
                                                </div>
                                                <button type="submit" class="btn btn-primary">Submit</button>
                                            </form>
                                        </div>
                                    </div>
                                    <div class="card">
                                        <div class="card-header">
                                            <h4>Exporting Delivery Postcode in to Excel<h4>
                                        </div>
                                        <div class="card-body">
                                            @if (!checkAccess('exportdeliverypostcode.excel'))
                                            <p class="text-danger">Access Restricted: Your current permissions do not
                                                allow this action. Please consult with your administrator if you require
                                                access.</p>
                                            @endif
                                            <button class="btn btn-primary"><a
                                                    href="{{ route('exportdeliverypostcode.excel') }}"> Export Delivery
                                                    Postcode </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </section>




                    </section>






                    @endsection