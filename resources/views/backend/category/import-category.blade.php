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



            @if (session('success'))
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
                            <h2><i class="fa fa-map-marker"></i>Import/Export Category</h2>
                        </div>



                        <section style="padding-to:60px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Importing Category<h4>
                                                        @if (!checkAccess('category.import'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <form method="POST" action="{{ route('category.import') }}"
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
                                                <h4>Exporting Category in to Excel<h4>
                                                        @if (!checkAccess('exportcategories.excel'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <button class="btn btn-primary"><a
                                                        href="{{ route('exportcategories.excel') }}"> Export Category </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>

                        <br><br>


                        <section style="padding-to:60px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Importing Image Category<h4>
                                                        @if (!checkAccess('category.import'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <form method="POST" action="{{ route('category.imageimport') }}"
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
                                                <h4>Exporting Image Category in to Excel<h4>
                                                        @if (!checkAccess('exportcategories.excel'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <button class="btn btn-primary"><a
                                                        href="{{ route('category.imageexport') }}"> Export Category </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>




                        </section>
                    @endsection
