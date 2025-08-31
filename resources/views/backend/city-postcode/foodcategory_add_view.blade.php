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
                        <button class="btn btn-info"><a href="{{ route('view.category') }}" class="text-white">Total Food
                                (Dishes) Category : {{ count($food_categories) }}
                            </a></button>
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
                    <h2><i class="fa fa-map-marker"></i>Food (Dishes) Category View</h2>
                </div>


                <div class="row">

                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Food (Dishes) Category View</label>

                            <div class="card mb-3">
                                <div class="card-header">
                                    <i class="fa fa-table"></i>Food (Dishes) Category View Table
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                            <thead>
                                                <tr>
                                                    <th>S.N.</th>
                                                    <th>Image</th>
                                                    <th>Food Category Name</th>
                                                    <th>Average Price</th>
                                                    <th>Features</th>
                                                    <th width width="22%">Action</th>
                                                </tr>
                                            </thead>

                                            <tbody>


                                                @foreach ($food_categories as $item)
                                                    <tr>
                                                        <td>{{ $food_categories->firstItem() + $loop->index }}</td>
                                                        <td><img src="{{ asset($item->fc_image) }}"
                                                                style="width:90px; height:70px;"> </td>
                                                        <td>{{ $item->foodcategory }}</td>
                                                        <td>{{ $item->fc_averageprice }}</td>
                                                        <td>
                                                            @if ($item->fc_features == 1)
                                                                <span class="badge badge-pill badge-success">Active</span>
                                                            @else
                                                                <span class="badge badge-pill badge-danger">Inactive</span>
                                                            @endif
                                                        </td>

                                                        <td>
                                                            @haveaccess('foodcategory.edit')
                                                                <button id="editbtndisplay" value="{{ $item->id }}"
                                                                    class="btn btn-info editbtn" title="Edit Food Category"><i
                                                                        class="fa fa-pencil"></i> </button>
                                                            @endhaveaccess
                                                            @haveaccess('foodcategory.delete')
                                                                <a href="{{ route('foodcategory.delete', $item->id) }}"
                                                                    class="btn btn-danger" title="Delete Food Category"
                                                                    id="delete">
                                                                    <i class="fa fa-trash"></i></a>
                                                            @endhaveaccess
                                                            @haveaccess('view-foodcategory')
                                                                <a href="{{ route('view-foodcategory') }}"
                                                                    class="btn btn-primary" title="View Food Category"><i
                                                                        class="fa fa-eye"></i>
                                                                </a>
                                                            @endhaveaccess

                                                            @if ($item->fc_features == 1)
                                                                @haveaccess('foodcategory.inactive')
                                                                    <a href="{{ route('foodcategory.inactive', $item->id) }}"
                                                                        class="btn btn-danger" title="InActive Now"><i
                                                                            class="fa fa-arrow-down"></i> </a>
                                                                @endhaveaccess
                                                            @else
                                                                @haveaccess('foodcategory.active')
                                                                    <a href="{{ route('foodcategory.active', $item->id) }}"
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
                                <div class="card-footer small text-muted">Updated at {{ date('Y-m-d H:i:s') }}
                                </div>
                            </div>


                        </div>
                    </div>

                    <div class="col-md-4">
                        {{-- Add Food Category --}}
                        <div>
                            <div class="form-group" id="addCategory">
                                @if (!checkAccess('foodcategory.store'))
                                    <p class="text-danger">Access Restricted: Your current permissions do not allow this
                                        action.
                                        Please consult with your administrator if you require access.</p>
                                @endif
                                {{-- <form method="POST" action="{{ route('foodcategory.store') }}" enctype="multipart/form-data">
                                @csrf --}}
                                <form>
                                    <ul id="save_msgList"></ul>
                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h2><i class="fa fa-map-marker"></i>Add Food (Dish) Category</h2>
                                        </div>

                                        <div class="row">
                                            {{-- Food Category Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (EN)</label>
                                                    <input type="text" class="form-control foodcategory_add"
                                                        name="foodcategory" required>
                                                </div>
                                            </div>
                                            {{-- End Food Category Name --}}

                                            {{-- Food Category Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (NL)</label>
                                                    <input type="text" class="form-control foodcategory_nl_add"
                                                        name="foodcategory_nl" required>
                                                </div>
                                            </div>
                                            {{-- End Food Category Name --}}

                                            {{-- Food Category Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (FR)</label>
                                                    <input type="text" class="form-control foodcategory_fr_add"
                                                        name="foodcategory_fr" required>
                                                </div>
                                            </div>
                                            {{-- End Food Category Name --}}

                                              {{-- Food Category Name --}}
                                              <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (RU)</label>
                                                    <input type="text" class="form-control foodcategory_ru_add"
                                                        name="foodcategory_ru" required>
                                                </div>
                                            </div>
                                            {{-- End Food Category Name --}}

                                            {{-- Average Price --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Average Price</label>
                                                    <input type="text" class="form-control fc_averageprice_add"
                                                        name="fc_averageprice" required>
                                                </div>
                                            </div>
                                            {{-- End Average Price --}}

                                            {{-- Featured Category --}}
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <h6>Featured Category ? </h6>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input " type="radio"
                                                            name="fc_features" id="Active" value="1">
                                                        <label class="form-check-label" for="Active">Yes</label>
                                                    </div>

                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input " type="radio"
                                                            name="fc_features" id="Passive" value="0">
                                                        <label class="form-check-label" for="Passive">No</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End Featured Category --}}

                                            {{-- Category Image Upload  --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label class="form-label">Category Image Upload </label>

                                                    <input type="file" name="fc_image"
                                                        class="form-control category_image_upload_add "
                                                        onChange="mainThamUrl(this)">
                                                </div>
                                                <img src="" id="mainThmb" class="my-1">
                                            </div>
                                            {{-- End Category Image Upload  --}}


                                            <div class="text-xs-center">
                                                <button class="btn_1 medium add_food_category">Add Food Category</button>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- Edit Food Category --}}
                        <div id="editCategory" style="display: none;">
                            <div class="form-group">
                                @if (!checkAccess('foodcategory.update'))
                                    <p class="text-danger">Access Restricted: Your current permissions do not allow this
                                        action.
                                        Please consult with your administrator if you require access.</p>
                                @endif
                                <form>
                                    {{-- <form method="POST" action="{{ route('foodcategory.update') }}" enctype="multipart/form-data">
                                    @csrf --}}
                                    <ul id="update_msgList"></ul>
                                    <input type="hidden" name="id" class="id_edit">
                                    <input type="hidden" name="old_image" class="old_image_edit">

                                    <div class="box_general padding_bottom">

                                        <div class="header_box version_2 d-flex justify-content-between">
                                            <h2><i class="fa fa-map-marker"></i>Update Food (Dish) Category</h2>
                                            <button id="addbtndisplay" class="btn btn-success btn-sm">Add
                                                Category</button>
                                        </div>


                                        <div class="row">
                                            {{-- Food Category Name --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name</label>
                                                    <input type="text" class="form-control foodcategory_edit"
                                                        name="foodcategory">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (NL)</label>
                                                    <input type="text" class="form-control foodcategory_nl_edit"
                                                        name="foodcategory_nl">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (FR)</label>
                                                    <input type="text" class="form-control foodcategory_fr_edit"
                                                        name="foodcategory_nl">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Food Category Name (RU)</label>
                                                    <input type="text" class="form-control foodcategory_ru_edit"
                                                        name="foodcategory_ru">
                                                </div>
                                            </div>
                                            {{-- End Food Category Name --}}

                                            {{-- Food Average Price --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Average Price</label>
                                                    <input type="text" class="form-control fc_averageprice_edit"
                                                        name="fc_averageprice">
                                                </div>
                                            </div>
                                            {{-- End Food Average Price --}}


                                            {{-- food category features --}}
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <h6>Featured Category ? </h6>
                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input fc_features_edit" type="radio"
                                                            name="fc_features_edit" id="Active_edit" value="1">
                                                        <label class="form-check-label" for="Active">Yes</label>
                                                    </div>


                                                    <div class="form-check form-check-inline">
                                                        <input class="form-check-input fc_features_edit" type="radio"
                                                            name="fc_features_edit" id="Passive_edit" value="0">
                                                        <label class="form-check-label" for="Passive">No</label>
                                                    </div>
                                                </div>
                                            </div>
                                            {{-- End food category features --}}

                                            {{-- Category Image Upload --}}
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label class="form-label">Update Category Image</label>
                                                    <input type="file" name="fc_image_edit"
                                                        class="form-control fc_image_edit"
                                                        onChange="mainThamUrlEdit(this)">
                                                </div>
                                                <img class="my-2" src="" id="mainThmbEdit">
                                                <img class="my-2" src="" id="mainThmbEditShow">
                                            </div>
                                            {{-- Category Image Upload --}}

                                            <div class="text-xs-center">
                                                <button class="btn_1 medium update_food_category">Update Food
                                                    Category</button>
                                            </div>
                                        </div>

                                    </div>
                                </form>
                            </div>
                        </div>
                        {{-- End Food Category --}}



                    </div>
                </div>
            </div>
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

    <script>
        // add_food_category
        $(document).on('click', '.add_food_category', function(e) {
            e.preventDefault();

            $(this).text('Wait..');

            var formData = new FormData();
            formData.append('foodcategory', $('.foodcategory_add').val());
            formData.append('food_category_name_nl', $('.foodcategory_nl_add').val());
            formData.append('food_category_name_fr', $('.foodcategory_fr_add').val());
            formData.append('food_category_name_ru', $('.foodcategory_ru_add').val());
            formData.append('fc_averageprice', $('.fc_averageprice_add').val());
            formData.append('fc_features', $('input[name="fc_features"]:checked').val());
            formData.append('fc_image', $('.category_image_upload_add')[0].files[0]);

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: "{{ route('foodcategory.store') }}",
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
                        $('.add_food_category').text('Add Food Category');
                    } else {
                        $('#save_msgList').html("");
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.add_food_category').text('Add Food Category');
                        window.location.href =
                            "{{ route('set.food.category.store.session.message') }}";
                    }
                }
            });

        });
        // end add food category

        //edit food category
        $(document).on('click', '.editbtn', function(e) {

            // edit button click show edit category
            var addCategory = document.getElementById('addCategory');
            var editCategory = document.getElementById('editCategory');
            editCategory.style.display = 'block';
            addCategory.style.display = 'none';
            // end edit button click show edit category

            e.preventDefault();
            var category_food_id = $(this).val();
            $.ajax({
                type: "GET",
                url: "{{ route('foodcategory.edit', ':id') }}".replace(':id', category_food_id),
                success: function(response) {
                    console.log(response);
                    if (response.status == 404) {
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                    } else {
                        $('.foodcategory_edit').val(response.food_categories.foodcategory);
                        $('.foodcategory_nl_edit').val(response.food_categories.food_category_name_nl);
                        $('.foodcategory_fr_edit').val(response.food_categories.food_category_name_fr);
                        $('.foodcategory_ru_edit').val(response.food_categories.food_category_name_ru);
                        $('.fc_averageprice_edit').val(response.food_categories.fc_averageprice);

                        // Set the correct radio button as checked
                        if (response.food_categories.fc_features == 1) {
                            $('#Passive_edit').prop('checked', false);
                            $('#Active_edit').prop('checked', true);
                        } else {
                            $('#Active_edit').prop('checked', false);
                            $('#Passive_edit').prop('checked', true);
                        }

                        $('.id_edit').val(response.food_categories.id);
                        $('.old_image_edit').val(response.food_categories.category_icon);

                        $('#mainThmbEditShow').attr('src', response.food_categories.fc_image).width(100)
                            .height(100);
                    }
                }
            });
        });
        //end edit food category

        //update food category
        $(document).on('click', '.update_food_category', function(e) {
            e.preventDefault();

            $(this).text('Updating..');
            var id = $('.id_edit').val();

            // var data = {
            // 'name': $('#name').val(),
            // }

            var formData = new FormData();
            formData.append('foodcategory', $('.foodcategory_edit').val());
            formData.append('food_category_name_nl', $('.foodcategory_nl_edit').val());
            formData.append('food_category_name_fr', $('.foodcategory_fr_edit').val());
            formData.append('food_category_name_ru', $('.foodcategory_ru_edit').val());
            formData.append('fc_averageprice', $('.fc_averageprice_edit').val());
            formData.append('fc_features', $('input[name="fc_features_edit"]:checked').val());

            formData.append('fc_image', $('.fc_image_edit')[0].files[0]);
            formData.append('id', $('.id_edit').val());
            formData.append('old_image', $('.old_image_edit').val());

            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            $.ajax({
                type: "POST",
                url: "{{ route('foodcategory.update', ':id') }}".replace(':id', id),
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
                        $('.update_food_category').text('Update Food Category');
                    } else {
                        $('#update_msgList').html("");
                        $('#success_message').addClass('alert alert-success');
                        $('#success_message').text(response.message);
                        $('.update_food_category').text('Update Food Category');
                        window.location.href =
                            "{{ route('set.food.category.update.session.message') }}";
                    }
                }

            });

        });
        //end update food category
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
