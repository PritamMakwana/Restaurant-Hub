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
                    @haveaccess('view.category')
                        <button class="btn btn-info"><a href="{{ route('view.category') }}" class="text-white">Total City Codes
                                : {{ count($city_postcodes) }} </a></button>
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
                    <h2><i class="fa fa-map-marker"></i>City & Post Code Details View</h2>
                </div>


                <div class="row">

                    <div class="col-md-8">
                        <div class="form-group">
                            <label>City & Post Codes</label>

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i>City & Post Code Details View Table
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Country Name</th>
                                                    <th>City Name</th>
                                                    <th>Postcode</th>
                                                    <th>Status</th>
                                                    <th width="25%">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>



                                                @foreach ($city_postcodes as $item)
                                                    <tr>
                                                        <td>{{ $city_postcodes->firstItem() + $loop->index }}</td>
                                                        <td>{{ $item->country }}</td>
                                                        <td>{{ $item->city }}</td>
                                                        <td>{{ $item->postcode }}</td>
                                                        <td>
                                                            @if ($item->status == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>
                                                        <td>
                                                            @haveaccess('citypostcode.edit')
                                                                <a href="{{ route('citypostcode.edit', $item->id) }}"
                                                                    class="btn btn-info" title="City & Postcode Edit Data"><i
                                                                        class="fa fa-pencil"></i> </a>
                                                            @endhaveaccess
                                                            @haveaccess('citypostcode.delete')
                                                                <a href="{{ route('citypostcode.delete', $item->id) }}"
                                                                    class="btn btn-danger" title="City & Postcode Delete Data"
                                                                    id="delete"> <i class="fa fa-trash"></i></a>
                                                            @endhaveaccess
                                                            @haveaccess('view-citypostcode')
                                                                <a href="{{ route('view-citypostcode') }}"
                                                                    class="btn btn-primary"
                                                                    title="City & Postcode Details Data"><i
                                                                        class="fa fa-eye"></i>
                                                                </a>
                                                            @endhaveaccess

                                                            @if ($item->status == 1)
                                                                @haveaccess('citypostcode.inactive')
                                                                    <a href="{{ route('citypostcode.inactive', $item->id) }}"
                                                                        class="btn btn-danger" title="InActive Now"><i
                                                                            class="fa fa-arrow-down"></i> </a>
                                                                @endhaveaccess
                                                            @else
                                                                @haveaccess('citypostcode.active')
                                                                    <a href="{{ route('citypostcode.active', $item->id) }}"
                                                                        class="btn btn-success" title="Active Now"><i
                                                                            class="fa fa-arrow-up"></i> </a>
                                                                @endhaveaccess
                                                            @endif

                                                        </td>

                                                    </tr>
                                                @endforeach
                                                </tr>


                                        </table>
                                    </div>

                                    {!! $city_postcodes->links() !!}
                                </div>
                                <div class="card-footer small text-muted">Updated at {{ date('Y-m-d H:i:s') }}
                                </div>
                            </div>





                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            @if (!checkAccess('citypostcode.store'))
                                <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                                    Please consult with your administrator if you require access.</p>
                            @endif
                            <form method="POST" action="{{ route('citypostcode.store') }}" enctype="multipart/form-data">
                                @csrf

                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add City & Post Code</h2>
                                    </div>


                                    <div class="row">


                                        <div class="col-md-12">
                                            <h6>Select the Country</h6>
                                            <div class="form-group">

                                                <select class="custom-select" name="country">
                                                    <option selected>Select Country</option>
                                                    <option value="Belgium">Belgium</option>
                                                    <option value="Canada">Canada</option>
                                                    <option value="kyrgyzstan">kyrgyzstan</option>
                                                    <option value="Nederlands">Nederlands </option>
                                                    <option value="France">France </option>
                                                    <option value="Nepal">Nepal</option>
                                                    <option value="Spain">Spain</option>
                                                    <option value="Portugal">Portugal </option>
                                                </select>

                                            </div>
                                        </div>



                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Enter the City Name</label>
                                                <input type="text" class="form-control" name="city" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Enter Postcode</label>
                                                <input type="text" class="form-control" name="postcode">
                                            </div>
                                            @error('postcode')
                                                <span class="text-danger white">{{ $message }} </span>
                                            @enderror
                                        </div>



                                        <div class="col-md-12">
                                            <div class="form-group">
                                                <h6>City & Postcode Status </h6>
                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="Active" value="1">
                                                    <label class="form-check-label" for="Active">Active</label>
                                                </div>

                                                <div class="form-check form-check-inline">
                                                    <input class="form-check-input" type="radio" name="status"
                                                        id="Passive" value="0">
                                                    <label class="form-check-label" for="Passive">Passive</label>
                                                </div>
                                            </div>
                                        </div>


                                        <div class="text-xs-center">
                                            <button class="btn_1 medium" type="submit">Add City & Postcode</button>
                                        </div>
                                    </div>

                                </div>
                        </div>
                    </div>

                </div>
                </form>
            </div>










        @endsection
