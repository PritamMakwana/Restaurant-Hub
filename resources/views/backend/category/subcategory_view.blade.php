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
                @haveaccess('')
                <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                        Info</a></button>
                @endhaveaccess
                @haveaccess('')
                <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                    </a></button>
                @endhaveaccess
                @haveaccess('')
                <button class="btn btn-danger"><a href="{{ route('add.otherdetails') }}" class="text-white">Other
                        Details </a></button>
                @endhaveaccess
                @haveaccess('')
                <button class="btn btn-info"><a href="{{ route('view.subcategory') }}" class="text-white">Total Sub
                        Category {{ count($subcategory) }} </a></button>
                @endhaveaccess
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



        <div class="box_general padding_bottom">
            <div class="header_box version_2">
                <h2><i class="fa fa-map-marker"></i>Sub Categories List</h2>
            </div>


            <div class="row">

                <div class="col-md-8">
                    <div class="form-group">
                        <label>Sub Categories</label>

                        <div class="card mb-3">
                            <div class="card-header">
                                <i class="fa fa-table"></i>Categories Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Sub Category Name (EN)</th>
                                                <th>Sub Category Name (NL)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>



                                            @foreach($subcategory as $item)

                                            <tr>

                                                <td> {{ $item['category']['category_name_en'] }}</td>
                                                <td>{{ $item->subcategory_name_en }}</td>
                                                <td>{{ $item->subcategory_name_nl }}</td>
                                                <td>
                                                    @haveaccess('subcategory.edit')
                                                    <a href="{{ route('subcategory.edit',$item->id) }}"
                                                        class="btn btn-info" title="Edit Sub Category"><i
                                                            class="fa fa-pencil"></i></a>
                                                    @endhaveaccess
                                                    @haveaccess('subcategory.delete')
                                                    <a href="{{ route('subcategory.delete',$item->id) }}"
                                                        class="btn btn-danger" id="delete" title="Delete Sub Category"
                                                        id="delete"> <i class="fa fa-trash"></i></a>
                                                    @endhaveaccess
                                                    @haveaccess('view.subcategory')
                                                    <a href="{{ route('view.subcategory',$item->id) }}"
                                                        class="btn btn-success" title="View Sub Category"><i
                                                            class="fa fa-eye"></i> </a>
                                                    @endhaveaccess
                                                    @if($item->status == 1)
                                                    @haveaccess('citypostcode.inactive')
                                                    <a href="{{ route('citypostcode.inactive',$item->id) }}"
                                                        class="btn btn-danger" title="InActive Now"><i
                                                            class="fa fa-arrow-down"></i> </a>
                                                    @endhaveaccess
                                                    @else
                                                    @haveaccess('citypostcode.active')
                                                    <a href="{{ route('citypostcode.active',$item->id) }}"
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


                            </div>
                            <div class="card-footer small text-muted">Updated at </div>
                        </div>



                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        @if (!checkAccess('subcategory.store'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                            Please consult with your administrator if you require access.</p>
                        @endif
                        <form method="POST" action="{{ route('subcategory.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Add Sub Category</h2>
                                </div>


                                <div class="row">


                                    <div class="col-md-12 center">
                                        <div class="form-group">

                                            <label>Select Category Name</label>
                                            <select class="custom-select" name="category_id">
                                                <option value="" selected="" disabled="">Select Category</option>
                                                @foreach($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->category_name_en }}
                                                </option>
                                                @endforeach
                                            </select>
                                        </div>

                                    </div>




                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Sub Category Name (EN)</label>
                                            <input type="text" class="form-control" name="subcategory_name_en" required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Sub Category Name (NL)</label>
                                            <input type="text" class="form-control" name="subcategory_name_nl" required>
                                        </div>
                                    </div>


                                    <div class="text-xs-center">
                                        <button class="btn_1 medium" type="submit">Add Sub Category</button>
                                    </div>
                                </div>

                            </div>
                    </div>
                </div>

            </div>
            </form>
        </div>










        @endsection