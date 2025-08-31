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
                <li class="breadcrumb-item active">Exporting Openinghours</li>
            </ol>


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
                            <h2><i class="fa fa-map-marker"></i>Import/Export Openinghours</h2>
                        </div>



                        <section style="padding-to:60px;">
                            <div class="container">
                                <div class="row">
                                    <div class="col-md-8 offset-md-2">
                                        <div class="card">
                                            <div class="card-header">
                                                <h4>Importing Openinghours<h4>
                                                        @if (!checkAccess('openinghours.import'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <form method="POST" action="{{ route('openinghours.import') }}"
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
                                                <h4>Exporting Openinghours in to Excel<h4>
                                                        @if (!checkAccess('exportOpeninghours.excel'))
                                                            <p class="text-danger">Access Restricted: Your current
                                                                permissions
                                                                do not allow this action. Please consult with your
                                                                administrator
                                                                if you require access.</p>
                                                        @endif
                                            </div>
                                            <div class="card-body">
                                                <button class="btn btn-primary"><a
                                                        href="{{ route('exportOpeninghours.excel') }}">
                                                        Export Openinghours </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </section>




                        </section>
                    @endsection
