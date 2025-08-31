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
                        <button class="btn btn-info"><a href="{{ route('view.category') }}" class="text-white">Total Category :
                                {{ count($categories) }} </a></button>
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

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div id="success_message"></div>


            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Categories List</h2>
                </div>


                <div class="row">

                    <div class="col-md-8">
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
                                                    <th>S.N.</th>
                                                    <th>Category Icon</th>
                                                    <th>Seller ID</th>
                                                    <th>Restaurant ID</th>
                                                    <th>Restaurant Name</th>
                                                    <th>Category Name (EN)</th>
                                                    {{-- <th>Category Name (NL)</th>
                                                    <th>Category Name (FR)</th>
                                                    <th>Category Name (RU)</th> --}}
                                                    <th>Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>



                                                @foreach ($categories as $item)
                                                    <tr>
                                                        <td>{{ $categories->firstItem() + $loop->index }}</td>
                                                        <td><img src="{{ asset($item->category_icon) }}"
                                                                style="width:120px; height:70px;"> </td>
                                                        <td>{{ $item->seller_id }}</td>
                                                        <td>{{ $item->restaurant_id }}</td>
                                                        <td>{{ $item->restaurant_name }}</td>
                                                        <td>{{ $item->category_name_en }}</td>
                                                        {{-- <td>{{ $item->category_name_nl }}</td>
                                                        <td>{{ $item->category_name_fr }}</td>
                                                        <td>{{ $item->category_name_ru }}</td> --}}
                                                        <td>
                                                            @haveaccess('category.edit')
                                                                <button id="editbtndisplay" class="btn btn-info editbtn"
                                                                    value="{{ $item->id }}">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                        height="16" fill="currentColor"
                                                                        class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                                        <path
                                                                            d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z" />
                                                                        <path fill-rule="evenodd"
                                                                            d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z" />
                                                                    </svg>
                                                                </button>
                                                            @endhaveaccess

                                                            @haveaccess('category.delete')
                                                                <a href="{{ route('category.delete', $item->id) }}"
                                                                    class="btn btn-danger" id="delete">
                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16"
                                                                        height="16" fill="currentColor" class="bi bi-trash"
                                                                        viewBox="0 0 16 16">
                                                                        <path
                                                                            d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z" />
                                                                        <path fill-rule="evenodd"
                                                                            d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z" />
                                                                    </svg>
                                                                </a>
                                                            @endhaveaccess

                                                            @haveaccess('view.category')
                                                                <a href="{{ route('view.category', $item->id) }}"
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
                                    <!-- {{ $categories->links() }} -->

                                    {!! $categories->links() !!}

                                </div>
                                <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                            </div>



                            <!-- ================================= Catetory Add ================================================= -->


                        </div>
                    </div>

                    <div class="col-md-4">
                        {{-- Add Category --}}
                        <div>
                            <div class="form-group" id="addCategory">
                                @if (!checkAccess('category.store'))
                                    <p class="text-danger">Access Restricted: Your current permissions do not allow this
                                        action.
                                        Please consult with your administrator if you require access.</p>
                                @endif
                                <form>
                                    <ul id="save_msgList"></ul>
                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h2><i class="fa fa-map-marker"></i>Add Categories</h2>
                                        </div>
                                        <div class="row">
                                            {{-- seller id --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Seller ID</label>
                                                    <select class="custom-select" name="seller_id">
                                                        <option value="" selected="" disabled="">Select Seller
                                                            Id
                                                        </option>
                                                        @php
                                                            $sellers = App\Models\Seller::orderBy('name', 'asc')->get();
                                                        @endphp
                                                        @foreach ($sellers as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Restaurant Id --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <select class="custom-select restaurant_id_add" name="restaurant_id">
                                                        {{-- <option selected disabled>Select Restaurant
                                                        Id
                                                    </option> --}}
                                                        @php
                                                            $restaurants = App\Models\Restaurant::orderBy(
                                                                'restaurantname',
                                                                'asc',
                                                            )->get();
                                                        @endphp
                                                        @foreach ($restaurants as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->restaurantname }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Restaurant Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <select class="custom-select restaurant_name_add"
                                                        name="restaurant_name">
                                                        {{-- <option  selected disabled>Select Restaurant
                                                        Name
                                                    </option> --}}
                                                        @php
                                                            $restaurants = App\Models\Restaurant::orderBy(
                                                                'restaurantname',
                                                                'asc',
                                                            )->get();
                                                        @endphp
                                                        @foreach ($restaurants as $item)
                                                            <option value="{{ $item->restaurantname }}">
                                                                {{ $item->restaurantname }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Category Name (EN) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (EN)</label>
                                                    <input type="text" class="form-control category_name_en_add"
                                                        name="category_name_en">
                                                </div>
                                            </div>
                                            {{-- Category Name (NL) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (NL)</label>
                                                    <input type="text" class="form-control category_name_nl_add"
                                                        name="category_name_nl">
                                                </div>
                                            </div>
                                            {{-- Category Name (FR) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (FR)</label>
                                                    <input type="text" class="form-control category_name_fr_add"
                                                        name="category_name_fr">
                                                </div>
                                            </div>

                                            {{-- Category Name (RU) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (RU)</label>
                                                    <input type="text" class="form-control category_name_ru_add"
                                                        name="category_name_ru">
                                                </div>
                                            </div>
                                            {{-- Category Image Upload --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label class="form-label">Category Image Upload </label>
                                                    <input type="file" name="category_icon"
                                                        class="form-control category_icon_add"
                                                        onChange="mainThamUrlEdit(this)">
                                                </div>
                                                <img class="my-2" src="" id="mainThmb">
                                            </div>
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium add_category">Add Category</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- End  Add Category --}}

                        {{-- Edit Category --}}
                        <div id="editCategory" style="display: none;">
                            <div class="form-group">
                                @if (!checkAccess('category.update'))
                                    <p class="text-danger">Access Restricted: Your current permissions do not allow this
                                        action.
                                        Please consult with your administrator if you require access.</p>
                                @endif
                                <form>
                                    <ul id="update_msgList"></ul>
                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2 d-flex justify-content-between">
                                            <h2><i class="fa fa-map-marker"></i>Edit Categories</h2>
                                            <button id="addbtndisplay" class="btn btn-success btn-sm">Add
                                                Category</button>
                                        </div>
                                        <div class="row">
                                            <input type="hidden" class="id_edit" name="id">
                                            <input type="hidden" class="old_image_edit" name="old_image">
                                            {{-- seller id --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Seller ID</label>
                                                    <select class="custom-select" name="seller_id">
                                                        <option value="" selected="" disabled="">Select
                                                            Seller Id
                                                        </option>
                                                        @php
                                                            $sellers = App\Models\Seller::orderBy('name', 'asc')->get();
                                                        @endphp
                                                        @foreach ($sellers as $item)
                                                            <option value="{{ $item->id }}">{{ $item->name }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Restaurant Id --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Id</label>
                                                    <select class="custom-select restaurant_id_edit" name="restaurant_id">
                                                        {{-- <option value="" selected="" disabled="">Select Restaurant Id</option> --}}
                                                        @php
                                                            $restaurants = App\Models\Restaurant::orderBy(
                                                                'restaurantname',
                                                                'asc',
                                                            )->get();
                                                        @endphp
                                                        @foreach ($restaurants as $item)
                                                            <option value="{{ $item->id }}">
                                                                {{ $item->restaurantname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Restaurant Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Restaurant Name</label>
                                                    <select class="custom-select restaurant_name_edit"
                                                        name="restaurant_name">
                                                        {{-- <option value="" selected="" disabled="">Select
                                                            Restaurant Name</option> --}}
                                                        @php
                                                            $restaurants = App\Models\Restaurant::orderBy(
                                                                'restaurantname',
                                                                'asc',
                                                            )->get();
                                                        @endphp
                                                        @foreach ($restaurants as $item)
                                                            <option value="{{ $item->restaurantname }}">
                                                                {{ $item->restaurantname }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            {{-- Category Name (EN) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (EN)</label>
                                                    <input type="text" class="form-control category_name_en_edit"
                                                        name="category_name_en">
                                                </div>
                                            </div>
                                            {{-- Category Name (NL) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (NL)</label>
                                                    <input type="text" class="form-control category_name_nl_edit"
                                                        name="category_name_nl">
                                                </div>
                                            </div>
                                            {{-- Category Name (FR) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (FR)</label>
                                                    <input type="text" class="form-control category_name_fr_edit"
                                                        name="category_name_fr">
                                                </div>
                                            </div>
                                            {{-- Category Name (RU) --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Category Name (RU)</label>
                                                    <input type="text" class="form-control category_name_ru_edit"
                                                        name="category_name_ru">
                                                </div>
                                            </div>
                                            {{-- Category Image Upload --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label class="form-label">Category Image Upload </label>
                                                    <input type="file" name="category_icon"
                                                        class="form-control category_icon_edit"
                                                        onChange="mainThamUrlEdit(this)">
                                                </div>
                                                <img class="my-2" src="" id="mainThmbEdit">
                                                <img class="my-2" src="" id="mainThmbEditShow">
                                            </div>
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium Edit_category">Edit Category</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- End Edit Category --}}

                    </div>

                </div>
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

                function mainThamUrlEdit(input) {
                    if (input.files && input.files[0]) {
                        var reader = new FileReader();
                        reader.onload = function(e) {
                            $('#mainThmbEdit').attr('src', e.target.result).width(100).height(100);
                        };
                        reader.readAsDataURL(input.files[0]);
                    }
                }
            </script>
            {{-- <script src="https://code.jquery.com/jquery-3.7.1.js" integrity="sha256-eKhayi8LEQwp4NKxN+CfCh+3qOVUtJn3QNZ0TciWLP4="
                crossorigin="anonymous"></script> --}}

            <script>
                // add category
                $(document).on('click', '.add_category', function(e) {
                    e.preventDefault();

                    $(this).text('Wait..');

                    var formData = new FormData();
                    formData.append('restaurant_id', $('.restaurant_id_add').val());
                    formData.append('restaurant_name', $('.restaurant_name_add').val());
                    formData.append('category_name_en', $('.category_name_en_add').val());
                    formData.append('category_name_nl', $('.category_name_nl_add').val());
                    formData.append('category_name_fr', $('.category_name_fr_add').val());
                    formData.append('category_name_ru', $('.category_name_ru_add').val());
                    formData.append('category_icon', $('.category_icon_add')[0].files[0]);

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: "{{ route('category.store') }}",
                        data: formData,
                        contentType: false,
                        processData: false,
                        dataType: "json",
                        success: function(response) {
                            if (response.status == 400) {
                                $('#save_msgList').html("");
                                $('#save_msgList').addClass('alert alert-danger');
                                $.each(response.errors, function(key, err_value) {
                                    $('#save_msgList').append('<li>' + err_value + '</li>');
                                });
                                $('.add_category').text('Add Category');
                            } else {
                                $('#save_msgList').html("");
                                $('#success_message').addClass('alert alert-success');
                                $('#success_message').text(response.message);
                                $('.add_category').text('Add Category');
                                window.location.href = "{{ route('set.category.store.session.message') }}";
                            }
                        }
                    });

                });
                // end add category
                //edit category
                $(document).on('click', '.editbtn', function(e) {

                    // edit button click show edit category
                    var addCategory = document.getElementById('addCategory');
                    var editCategory = document.getElementById('editCategory');
                    editCategory.style.display = 'block';
                    addCategory.style.display = 'none';
                    // end edit button click show edit category

                    e.preventDefault();
                    var category_id = $(this).val();
                    $.ajax({
                        type: "GET",
                        url: "{{ route('category.edit', ':id') }}".replace(':id', category_id),
                        success: function(response) {
                            if (response.status == 404) {
                                $('#success_message').addClass('alert alert-success');
                                $('#success_message').text(response.message);
                            } else {
                                $('.restaurant_id_edit').val(response.categories.restaurant_id);
                                $('.restaurant_name_edit').val(response.categories.restaurant_name);
                                $('.category_name_en_edit').val(response.categories.category_name_en);
                                $('.category_name_nl_edit').val(response.categories.category_name_nl);
                                $('.category_name_fr_edit').val(response.categories.category_name_fr);
                                $('.category_name_ru_edit').val(response.categories.category_name_ru);

                                $('.id_edit').val(response.categories.id);
                                $('.old_image_edit').val(response.categories.category_icon);

                                $('#mainThmbEditShow').attr('src', response.categories.category_icon).width(100)
                                    .height(100);
                            }
                        }
                    });
                });
                //end edit category

                //update category
                $(document).on('click', '.Edit_category', function(e) {
                    e.preventDefault();

                    $(this).text('Updating..');
                    var id = $('.id_edit').val();

                    // var data = {
                    // 'name': $('#name').val(),
                    // }

                    var formData = new FormData();
                    formData.append('restaurant_id', $('.restaurant_id_edit').val());
                    formData.append('restaurant_name', $('.restaurant_name_edit').val());
                    formData.append('category_name_en', $('.category_name_en_edit').val());
                    formData.append('category_name_nl', $('.category_name_nl_edit').val());
                    formData.append('category_name_fr', $('.category_name_fr_edit').val());
                    formData.append('category_name_ru', $('.category_name_ru_edit').val());
                    formData.append('category_icon', $('.category_icon_edit')[0].files[0]);
                    formData.append('id', $('.id_edit').val());
                    formData.append('old_image', $('.old_image_edit').val());

                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        }
                    });

                    $.ajax({
                        type: "POST",
                        url: "{{ route('category.update', ':id') }}".replace(':id', id),
                        data: formData,
                        processData: false,
                        contentType: false,
                        success: function(response) {
                            if (response.status == 400) {
                                $('#update_msgList').html("");
                                $('#update_msgList').addClass('alert alert-danger');
                                $.each(response.errors, function(key, err_value) {
                                    $('#update_msgList').append('<li>' + err_value +
                                        '</li>');
                                });
                                $('.Edit_category').text('Edit Category');
                            } else {
                                $('#update_msgList').html("");
                                $('#success_message').addClass('alert alert-success');
                                $('#success_message').text(response.message);
                                $('.Edit_category').text('Edit Category');
                                window.location.href = "{{ route('set.category.update.session.message') }}";
                            }
                        }

                    });

                });
                //end update category

                // add button click show add category
                document.getElementById('addbtndisplay').addEventListener('click', function() {
                    var addCategory = document.getElementById('addCategory');
                    var editCategory = document.getElementById('editCategory');
                    addCategory.style.display = 'block';
                    editCategory.style.display = 'none';
                });
                // end add button click show add category
            </script>
        @endsection
