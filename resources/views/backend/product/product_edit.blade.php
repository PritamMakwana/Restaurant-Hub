@extends('admin.admin_master')
@section('admin')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>

    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb mt-5">
                <li class="breadcru
                mb-item">
                    <a href="{{ route('dashboard') }}">Dashboard / Product Manage </a>
                    <a href="{{ route('viewproducts') }}">/ Products List / </a>
                </li>
                <li class="breadcrumb-item active">Edit Product</li>
            </ol>

            <div class="col-12">
                <p class="align-right">
                    <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                            Info</a></button>
                    <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                        </a></button>
                    <button class="btn btn-danger"><a href="{{ route('add.otherdetails') }}" class="text-white">Other
                            Details </a></button>
                    <button class="btn btn-danger"><a href="{{ route('form.new') }}" class="text-white">Delivery Postcodes
                        </a></button>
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

                <form method="POST" action="{{ route('product.update') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="id" value="{{ $products->id }}">

                    {{-- Edit Product: Select Restaurant, Category, and Subcategory --}}
                    <div class="box_general padding_bottom">

                        <div class="header_box version_2">
                            <h5 class="text-success">Add New Product: Select Restaurant, Category, and Subcategory</h5>
                        </div>

                        <div class="row">

                            <div class="col-md-2 center">
                                <div class="form-group">
                                    <label>Model Number</label>
                                    <input type="text" class="form-control" name="model_nr"
                                        value="{{ $products->model_nr }}">
                                    @error('model_nr')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label>Select Restaurant Name</label>
                                    <select class="custom-select" name="restaurant_name" value="restaurant_name">
                                        <option value="" selected="" disabled="">None</option>
                                        @php
                                            $restaurants = App\Models\Restaurant::orderBy(
                                                'restaurantname',
                                                'asc',
                                            )->get();
                                        @endphp

                                        @foreach ($restaurants as $restaurant)
                                            <option value="{{ $restaurant->restaurantname }}"
                                                {{ $restaurant->restaurantname == $products->restaurant_name ? 'selected' : '' }}>
                                                {{ $restaurant->restaurantname }}</option>
                                        @endforeach
                                        @error('restaurant_name')
                                            <div class="text-danger">{{ $message }}</div>
                                        @enderror
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label>Restaurant ID</label>
                                    <select class="custom-select" name="restaurant_id" value="restaurant_id">
                                        <option value="" selected="" disabled="">Select as same item which
                                            is in Restaurant Name</option>
                                        @php
                                            $restaurants = App\Models\Restaurant::orderBy(
                                                'restaurantname',
                                                'asc',
                                            )->get();
                                        @endphp
                                        @foreach ($restaurants as $restaurant)
                                            <option value="{{ $restaurant->id }}"
                                                {{ $restaurant->id == $products->restaurant_id ? 'selected' : '' }}>
                                                {{ $restaurant->restaurantname }}</option>
                                        @endforeach
                                    </select>
                                    @error('restaurant_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label for="category">Select Category Name</label>
                                    <select class="custom-select" name="category_name" id="category-dropdown">
                                        <option value="" selected="" disabled="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->category_name_en }}"
                                                {{ $category->category_name_en == $products->category_name ? 'selected' : '' }}>
                                                {{ $category->category_name_en }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_name')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label for="category">Select Category ID</label>
                                    <select class="custom-select" name="category_id" id="category-dropdown">
                                        <option value="" selected="" disabled="">Select Category</option>
                                        @foreach ($categories as $category)
                                            <option value="{{ $category->id }}"
                                                {{ $category->id == $products->category_id ? 'selected' : '' }}>
                                                {{ $category->category_name_en }}</option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label for="Subcategory">Select SubCategory Name</label>
                                    <select name="subcategory_id" class="form-control">
                                        <option value="" selected="" disabled="">Select SubCategory</option>
                                        @foreach ($subcategory as $sub)
                                            <option value="{{ $sub->id }}"
                                                {{ $sub->id == $products->subcategory_id ? 'selected' : '' }}>
                                                {{ $sub->subcategory_name_en }}</option>
                                        @endforeach
                                    </select>
                                    @error('subcategory_id')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                        </div>
                    </div>
                    {{-- End Edit Product: Select Restaurant, Category, and Subcategory --}}


                    {{-- Product Entry: Multi-Language Names, Sizes, and Descriptions --}}
                    <div class="box_general padding_bottom">

                        <div class="header_box version_2">
                            <h5 class="text-success">Product Entry: Multi-Language Names, Sizes, and Descriptions</h5>
                        </div>

                        <div class="row">
                            {{-- name --}}
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Name (EN) </label>
                                    <input type="text" class="form-control" name="product_name_en"
                                        value="{{ $products->product_name_en }}">
                                    @error('product_name_en')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Name (NL) </label>
                                    <input type="text" class="form-control" name="product_name_nl"
                                        value="{{ $products->product_name_nl }}">
                                    @error('product_name_nl')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>


                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Name (FR) </label>
                                    <input type="text" class="form-control" name="product_name_fr"
                                        value="{{ $products->product_name_fr }}">
                                    @error('product_name_fr')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Name (RU) </label>
                                    <input type="text" class="form-control" name="product_name_ru"
                                        value="{{ $products->product_name_ru }}">
                                    @error('product_name_ru')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                        </div>

                        {{-- size --}}
                        <div class="row">
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label for="product_size_en">Product Size (EN)<span
                                            class="text-danger"></span></span></label>
                                    <input type="text" name="product_size_en" class="form-control"
                                        data-role="tagsinput" value=" {{ $products->product_size_en }}">
                                    @error('product_size_en')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Size (Nl)<span class="text-danger"></span></span></label>
                                    <input type="text" name="product_size_nl" class="form-control"
                                        data-role="tagsinput" value=" {{ $products->product_size_nl }}">
                                    @error('product_size_nl')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Size (FR)<span class="text-danger"></span></span></label>
                                    <input type="text" name="product_size_fr" class="form-control"
                                        data-role="tagsinput" value=" {{ $products->product_size_fr }}">
                                    @error('product_size_fr')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Product Size (RU)<span class="text-danger"></span></span></label>
                                    <input type="text" name="product_size_ru" class="form-control"
                                        data-role="tagsinput" value=" {{ $products->product_size_ru }}">
                                    @error('product_size_ru')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        {{-- description --}}
                        <div class="row">
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (EN)
                                    </label>
                                    <textarea class="form-control" id="productdescription" name="long_descp_en" rows="4">{{ $products->long_descp_en }}</textarea>
                                    @error('long_descp_en')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (NL)
                                    </label>
                                    <textarea class="form-control" id="productdescription" name="long_descp_nl" rows="4">{{ $products->long_descp_nl }}</textarea>
                                    @error('long_descp_nl')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (FR)
                                    </label>
                                    <textarea class="form-control" id="productdescription" name="long_descp_fr" rows="4">{{ $products->long_descp_fr }}</textarea>
                                    @error('long_descp_fr')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (RU)
                                    </label>
                                    <textarea class="form-control" id="productdescription" name="long_descp_ru" rows="4">{{ $products->long_descp_ru }}</textarea>
                                    @error('long_descp_ru')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>


                    </div>
                    {{-- End Product Entry: Multi-Language Names, Sizes, and Descriptions --}}

                    {{-- Product Customization: Tags, Pricing, Offers, and Attributes --}}
                    <div class="box_general padding_bottom">

                        <div class="header_box version_2">
                            <h5 class="text-success">Product Customization: Tags, Pricing, Offers, and Attributes</h5>
                        </div>


                        <div class="row">
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Product Tags </label>
                                    <input type="text" class="form-control" name="product_tags" data-role="tagsinput"
                                        value="{{ $products->product_tags }}">
                                    @error('product_tags')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Kitchen Type (Hot / Cold) </label>
                                    <input type="text" class="form-control" name="product_code"
                                        value="{{ $products->product_code }}" data-role="tagsinput">
                                    @error('product_code')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Ingredients / Sauses</label>
                                    <input type="text" class="form-control" name="ingredient_saus"
                                        value="{{ $products->ingredient_saus }}" data-role="tagsinput">
                                    @error('ingredient_saus')
                                        <div class="text-danger">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Price</label>
                                    <input type="text" class="form-control" name="selling_price"
                                        value="{{ $products->selling_price }}">
                                    @error('selling_price')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Discount</label>
                                    <input type="text" class="form-control" name="discount_price"
                                        value="{{ $products->discount_price }}">
                                    @error('discount_price')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Tax Rate<span class="text-danger"></span></span></label>
                                    <input type="text" value="{{ $products->tax }}" name="tax"
                                        class="form-control" value="" data-role="tagsinput">
                                    @error('tax')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>


                        <hr>
                        <div class="row">

                            <div class="col-md-2">
                                <h6>Special Offer ? </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="special_offer" id="checkbox_1"
                                        value="1" {{ $products->special_offer == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="checkbox_1">Special Offer</label>
                                </div>
                            </div>

                            <div class="col-md-2">
                                <h6>Hot Deals ? </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="hot_deals" id="checkbox_3"
                                        value="1" {{ $products->hot_deals == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="checkbox_3">Hot Deals </label>
                                </div>
                            </div>


                            <div class="col-md-2">
                                <h6>Featured ? </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="checkbox" name="featured" id="checkbox_4"
                                        value="1" {{ $products->featured == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="checkbox_4">Featured</label>
                                </div>
                            </div>


                            <div class="col-md-4">
                                <h6>Veggie / Non Veggie </h6>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="special_deals" id="Veg"
                                        {{ $products->special_deals == 0 ? 'checked' : '' }} value="0">
                                    <label class="form-check-label" for="Veg">Veg</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="special_deals" id="Non-Veg"
                                        {{ $products->special_deals == 1 ? 'checked' : '' }} value="1">
                                    <label class="form-check-label" for="Non-Veg">Non-Veg</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="special_deals" id="Both"
                                        {{ $products->special_deals == 2 ? 'checked' : '' }} value="2">
                                    <label class="form-check-label" for="Both">Both</label>
                                </div>
                            </div>


                            <div class="col-md-2">
                                <h6>Status </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="Active"
                                        value="1" {{ $products->status == 1 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="Active">Active</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="Passive"
                                        value="0" {{ $products->status == 0 ? 'checked' : '' }}>
                                    <label class="form-check-label" for="Passive">Passive</label>
                                </div>
                                @error('status')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                            </div>

                        </div>
                    </div>
                    {{-- End Product Customization: Tags, Pricing, Offers, and Attributes --}}


                    {{-- Product Images: Single and Multiple Image Upload --}}
                    <div class="box_general padding_bottom">
                        <div class="header_box version_2">
                            <h5 class="text-success">Product Images: Single and Multiple Image Upload</h5>
                        </div>

                        <div class="row">
                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label class="form-label">Product Image Upload </label>

                                    <input type="file" name="product_thambnail" class="form-control"
                                        onChange="mainThamUrl(this)">
                                </div>
                                <img src="" id="mainThmb">
                            </div>


                            <div class="col-md-1 center">
                                <div class="form-group">
                                </div>
                            </div>


                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label class="form-label">Upload Multiple Image </label>
                                    <input type="file" name="multi_img[]" class="form-control" multiple=""
                                        id="multiImg">
                                </div>
                                <div class="row" id="preview_img"></div>
                            </div>
                            <input type="submit" class="btn btn-rounded btn-primary " value="Update Product">
                        </div>
                    </div>
                    {{-- End Product Images: Single and Multiple Image Upload --}}
                </form>

                <div class="box_general padding_bottom">
                    <div class="header_box version_2">

                        <!-- ///////////////// Start Multiple Image Update Area ///////// -->

                        <section class="content">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="box bt-3 border-info">
                                        <div class="box-header">
                                            <h4 class="box-title">Product Multiple Image <strong>Update</strong></h4>
                                        </div>

                                        <form method="POST" action="{{ route('update-product-image') }}"
                                            enctype="multipart/form-data">
                                            @csrf
                                            <div class="row row-sm">
                                                @foreach ($multiImgs as $img)
                                                    <div class="col-md-3">

                                                        <div class="card">
                                                            <img src="{{ asset($img->photo_name) }}" class="card-img-top"
                                                                style="height: 130px; width: 280px;">
                                                            <div class="card-body">
                                                                <h5 class="card-title">
                                                                    <a href="" class="btn btn-sm btn-danger"
                                                                        id="delete" title="Delete Data"><i
                                                                            class="fa fa-trash"></i> </a>
                                                                </h5>
                                                                <p class="card-text">
                                                                <div class="form-group">
                                                                    <label class="form-control-label">Change Image <span
                                                                            class="tx-danger">*</span></label>
                                                                    <input class="form-control" type="file"
                                                                        name="multi_img[{{ $img->id }}]">
                                                                </div>
                                                                </p>

                                                            </div>
                                                        </div>

                                                    </div><!--  end col md 3		 -->
                                                @endforeach
                                            </div>

                                            <div class="text-xs-right">
                                                <input type="submit" class="btn btn-rounded btn-primary mb-5"
                                                    value="Update Image">
                                            </div>
                                            <br><br>

                                        </form>
                                    </div>
                                </div>
                            </div> <!-- // end row  -->
                        </section>
                    </div>
                </div>


            </div>
        </div>
    </div>


    <script type="text/javascript">
        $(document).ready(function() {
            $('select[name="category_id"]').on('change', function() {
                var category_id = $(this).val();
                if (category_id) {
                    $.ajax({
                        url: "{{ url('/subsubcategory/subcategory/ajax') }}/" + category_id,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                            var d = $('select[name="subcategory_id"]').empty();
                            $.each(data, function(key, value) {
                                $('select[name="subcategory_id"]').append(
                                    '<option value="' + value.id + '">' + value
                                    .subcategory_name_en + '</option>');
                            });
                        },
                    });
                } else {
                    alert('danger');
                }
            });
        });


        function mainThamUrl(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#mainThmb').attr('src', e.target.result).width(100).height(100);
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        $(document).ready(function() {
            $('#multiImg').on('change', function() { //on file input change
                if (window.File && window.FileReader && window.FileList && window
                    .Blob) //check File API supported browser
                {
                    var data = $(this)[0].files; //this file data

                    $.each(data, function(index, file) { //loop though each file
                        if (/(\.|\/)(gif|jpe?g|png)$/i.test(file
                                .type)) { //check supported file type
                            var fRead = new FileReader(); //new filereader
                            fRead.onload = (function(file) { //trigger function on successful read
                                return function(e) {
                                    var img = $('<img/>').addClass('thumb').attr('src',
                                            e.target.result).width(100)
                                        .height(100); //create image element 
                                    $('#preview_img').append(
                                        img); //append image to output element
                                };
                            })(file);
                            fRead.readAsDataURL(file); //URL representing the file's data.
                        }
                    });

                } else {
                    alert("Your browser doesn't support File API!"); //if File API is absent
                }
            });
        });
    </script>
@endsection
