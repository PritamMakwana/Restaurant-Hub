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
                @haveaccess('all.subsubcategory')
                <button class="btn btn-info"><a href="{{ route('all.subsubcategory') }}" class="text-white">Sub
                        Subcategory : {{ count($sub_sub_categories) }} </a></button>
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
                <h2><i class="fa fa-map-marker"></i>Sub SubCategories List</h2>
            </div>


            <div class="row">

                <div class="col-md-8">
                    <div class="form-group">
                        <label>Sub Categories</label>

                        <div class="card mb-3">
                            <div class="card-header">
                                <i class="fa fa-table"></i>Sub SubCategories Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Category</th>
                                                <th>Sub Category Name</th>
                                                <th>Sub SubCategory (EN)</th>
                                                <th>Description (EN)</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>



                                            @foreach($sub_sub_categories as $item)

                                            <tr>
                                                <td>{{ $item['category']['category_name_en'] }}</td>
                                                <td>{{ $item['subcategory']['subcategory_name_en'] }}</td>
                                                <td>{{ $item->subsubcategory_name_en }}</td>
                                                <td>{{ $item->subsubcategory_des_en }}</td>

                                                <td>
                                                    @haveaccess('subsubcategory.edit')
                                                    <a href="{{ route('subsubcategory.edit',$item->id) }}"
                                                        class="btn btn-info">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="currentColor" class="bi bi-pencil-square"
                                                            viewBox="0 0 16 16">
                                                            <path
                                                                d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                            <path fill-rule="evenodd"
                                                                d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z" />
                                                        </svg>
                                                    </a>
                                                    @endhaveaccess
                                                    @haveaccess('subsubcategory.delete')
                                                    <a href="{{ route('subsubcategory.delete',$item->id) }}"
                                                        class="btn btn-danger" id="delete">
                                                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                                            fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                            <path
                                                                d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z" />
                                                            <path fill-rule="evenodd"
                                                                d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z" />
                                                        </svg>
                                                    </a>
                                                    @endhaveaccess
                                                    @haveaccess('view.subcategory')
                                                    <a href="{{ route('view.subcategory',$item->id) }}"
                                                        class="btn btn-success"><i
                                                            class="bi bi-pc-display-horizontal"></i>
                                                    </a>
                                                    @endhaveaccess
                                                </td>

                                            </tr>
                                            @endforeach
                                            </tr>

                                    </table>
                                </div>

                                {!! $sub_sub_categories->links() !!}


                            </div>
                            <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                        </div>





                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        @if (!checkAccess('subsubcategory.store'))
                        <p class="text-danger">Access Restricted: Your current permissions do not allow this action.
                            Please consult with your administrator if you require access.</p>
                        @endif
                        <form method="POST" action="{{ route('subsubcategory.store') }}" enctype="multipart/form-data">
                            @csrf

                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Add Sub SubCategory</h2>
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

                                            <label>Select Sub Category Name</label>
                                            <select name="subcategory_id" class="form-control">
                                                <option value="" selected="" disabled="">Select SubCategory</option>



                                            </select>
                                        </div>

                                    </div>



                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Sub SubCategory Name (EN)</label>
                                            <input type="text" class="form-control" name="subsubcategory_name_en"
                                                required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Sub SubCategory Name (NL)</label>
                                            <input type="text" class="form-control" name="subsubcategory_name_nl"
                                                required>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Description (EN)</label>
                                            <textarea class="form-control" name="subsubcategory_des_en"
                                                id="exampleFormControlTextarea1" rows="3"></textarea>
                                        </div>
                                    </div>

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Description (NL)</label>
                                            <textarea class="form-control" name="subsubcategory_des_nl"
                                                id="exampleFormControlTextarea2" rows="3"></textarea>
                                        </div>
                                    </div>


                                    <div class="text-xs-right">
                                        <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Add New">
                                    </div>
                                </div>

                            </div>
                    </div>
                </div>

            </div>
            </form>
        </div>




        <script type="text/javascript">
            $(document).ready(function() {
        $('select[name="category_id"]').on('change', function(){
            var category_id = $(this).val();
            if(category_id) {
                $.ajax({
                    url: "{{  url('/subsubcategory/subcategory/ajax') }}/"+category_id,
                    type:"GET",
                    dataType:"json",
                    success:function(data) {
                       var d =$('select[name="subcategory_id"]').empty();
                          $.each(data, function(key, value){
                              $('select[name="subcategory_id"]').append('<option value="'+ value.id +'">' + value.subcategory_name_en + '</option>');
                          });
                    },
                });
            } else {
                alert('danger');
            }
        });
    });
        </script>




        @endsection