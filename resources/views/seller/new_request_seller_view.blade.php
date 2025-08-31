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


            <div class="col-12">
                <p class="align-right">
                    @haveaccess('add.restaurant')
                    <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                            Info</a></button>
                    @endhaveaccess
                    @haveaccess('add.open')
                    <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                        </a></button>
                    @endhaveaccess
                    @haveaccess('add.otherdetails')
                    <button class="btn btn-danger"><a href="{{ route('add.otherdetails') }}" class="text-white">Other
                            Details </a></button>
                    @endhaveaccess
                   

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
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>New Request Seller (Merchant) List</h2>
                </div>


                <div class="row">

                    <div class="col-md-12">
                        <div class="form-group">

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i> Requested New Seller Lists
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                   
                                                    <th>Name</th>
                                                    <th>Restaurant Name</th>
                                                    <th>Company Name</th>
                                                    <th>Email</th>
                                                    <th>Phone</th>
                                                    <th>Address</th>
                                                    <th>VAT (BTW)</th>
                                                    <th>Status</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>



                                                @foreach ($newRequestSellers as $newseller)
                                                    <tr>
                                                        
                                                        <td>{{ $newseller->name }}</td>
                                                        <td>{{ $newseller->res_name }}</td>
                                                        <td>{{ $newseller->company_name }}</td>
                                                        <td>{{ $newseller->email }}</td>
                                                        <td>{{ $newseller->phone }}</td>
                                                        <td>{{ $newseller->address }}, {{ $newseller->postcode }} {{ $newseller->city }} </td>
                                                        <td>{{ $newseller->vat }}</td>
                                                        <td>
                                                            @if ($newseller->status == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>

                                                        
                                                    </tr>
                                                @endforeach
                                                </tr>

                                        </table>
                                    </div>

                                  

                                </div>
                                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                            </div>
                        </div>
                    </div>

                   

                </div>
         
                </form>
            </div>

            <script type="text/javascript">
                function mainThamUrl(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $('#mainThmb').attr('src', e.target.result).width(100).height(100);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
        @endsection

