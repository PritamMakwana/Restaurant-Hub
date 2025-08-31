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
                <li class="breadcrumb-item active">Add listing</li>
            </ol>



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
                    <h2><i class="fa fa-map-marker"></i>Categories List</h2>
                </div>


                <div class="row">

                    <div class="col-md-9">
                        <div class="form-group">
                            <label>Categories</label>

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i>Categories Table
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>Category Image</th>
                                                    <th>Restaurant Id</th>
                                                    <th>Restaurant Name</th>
                                                    <th>Category Name(en)</th>
                                                    <th>Category Name(nl)</th>
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>
                                                @foreach ($categories as $category)
                                                    <td> <a href="{{ $category->category_icon }}">
                                                            <img src={{ $category->category_icon }}
                                                                style="width: 60px; height: 60px"></a>
                                                    </td>
                                                    <td>{{ $category->restaurant_id }} </td>
                                                    <td>{{ $category->restaurant_name }}</td>
                                                    <td>{{ $category->category_name_en }}</td>
                                                    <td>{{ $category->category_name_nl }}</td>
                                                    <td>
                                                        <a class="btn btn-primary editBtn"
                                                            data-category-id="{{ $category->id }}">

                                                            <i class="fa fa-edit"></i>
                                                        </a>
                                                        <a href="{{route('owner.category.delete', $category->id)}}" class="btn btn-danger" onclick="return confirm('Are you sure you want to delete this item?');">
                                                            <i class="fa fa-trash"></i>

                                                        </a>
                                                    </td>



                                                    <tr>

                                                    </tr>
                                                @endforeach

                                        </table>
                                    </div>



                                </div>
                                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                            </div>





                        </div>
                    </div>

                    <div class="col-md-3">
                        <div class="form-group">

                            <form method="POST" action="{{ route('owner.category.store') }}"
                                enctype="multipart/form-data">
                                @csrf

                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add Categories</h2>
                                    </div>


                                    <div class="row">

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Seller ID</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $restaurant->seller_id }}" name="seller_id" readonly>

                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Restaurant Id</label>
                                                <input type="text" class="form-control" value="{{ $restaurant->id }}"
                                                    name="restaurant_id" readonly>
                                            </div>
                                        </div>


                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Restaurant Name</label>
                                                <input type="text" class="form-control"
                                                    value="{{ $restaurant->restaurantname }}" name="restaurant_name"
                                                    readonly>
                                            </div>
                                        </div>

                                        <input type="hidden" name="category_id">

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                
                                                <label>Category Name (EN)</label>
                                                <input type="text" class="form-control" name="category_name_en" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label>Category Name (NL)</label>
                                                <input type="text" class="form-control" name="category_name_nl" required>
                                            </div>
                                        </div>

                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                                <label class="form-label">Category Image Upload </label>

                                                <input type="file" name="category_icon" class="form-control"
                                                    onChange="mainThamUrl(this)">
                                            </div>
                                            
                                                <img src="" id="mainThmb">


                                        </div>

                                        <div class="text-xs-center">
                                            <button class="btn_1 medium" type="submit">Add Category</button>
                                        </div>
                                    </div>

                                </div>

                            </form>
                        </div>
                    </div>

                </div>

            </div>


            @push('scripts')
                <script type="text/javascript">
                    function mainThamUrl(input) {
                        if (input.files && input.files[0]) {
                            var reader = new FileReader();
                            reader.onload = function(e) {
                                $('#mainThmb').attr('src', e.target.result).width(200).height(100);
                                $('#imageLink').attr('href', e.target.result);
                            };
                            reader.readAsDataURL(input.files[0]);
                        }
                    }




                    $('.editBtn').click(function(e) {
                        e.preventDefault();

                        var categoryId = $(this).data('category-id');

                        $.ajax({
                            url: "{{ route('owner.category.edit') }}",
                            type: 'GET',
                            data: {
                                categoryId: categoryId
                            },
                            success: function(response) {
                                console.log(response);
                                $('input[name="category_id"]').val(response.editCategory.id)
                                $('input[name="category_name_en"]').val(response.editCategory.category_name_en);
                                $('input[name="category_name_nl"]').val(response.editCategory.category_name_nl);
                                $('#mainThmb').attr('src', response.editCategory.category_icon).width(200).height(100);
                               
                                  $('.btn_1').text('update Category');
                            },
                            error: function(xhr, status, error) {
                                // Handle the error case
                                console.error(xhr.responseText);
                            }
                        });
                    });
                </script>
            @endpush
        @endsection
