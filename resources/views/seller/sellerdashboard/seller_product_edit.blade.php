@extends('seller.seller_master')
@section('seller')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


    <div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb  mt-3">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Edit Product</li>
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

                    <form method="POST" action="{{ route('seller.dashboard.product.update') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $products->id }}">


                        <div class="box_general padding_bottom">
                            <div class="header_box version_2">
                                <h2><i class="fa fa-map-marker"></i>Edit Products</h2>
                            </div>

                            <!-- /////////////////////////////////  First Line /////////////////////////////////////////////// -->
                            <div class="row">
                                <div class="col-md-2 center">
                                    <div class="form-group">
                                        <label>Model Number</label>
                                        <input type="text" class="form-control" required name="model_nr"
                                            value="{{ $products->model_nr }}">
                                    </div>
                                </div>

                                <div class="col-md-5 center">
                                    <div class="form-group">
                                        <label>Restaurant Name</label>
                                        <input type="text" class="form-control" required name="restaurant_name"
                                            value="{{ $restaurant->restaurantname }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-5 center">
                                    <div class="form-group">
                                        <label>Restaurant ID</label>
                                        <input type="text" class="form-control" required name="restaurant_id"
                                            value="{{ $restaurant->id }}" readonly>
                                    </div>
                                </div>

                                <div class="col-md-4 center">
                                    <div class="form-group">
                                        <label for="category">Select Category Id</label>
                                        <select class="custom-select" name="category_id" id="category-dropdown"
                                            value="category_id">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ $category->id == $products->category_id ? 'selected' : '' }}>
                                                    {{ $category->category_name_en }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4 center">
                                    <div class="form-group">
                                        <label for="category">Select Category Name</label>
                                        <select class="custom-select" name="category_name" id="category-dropdown">
                                            <option value="">Select Category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->category_name_en }}"
                                                    {{ $category->id == $products->category_id ? 'selected' : '' }}>
                                                    {{ $category->category_name_en }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4 center">
                                    <div class="form-group">
                                        <label for="Subcategory">Select SubCategory Name</label>
                                        <select name="subcategory_id" class="form-control">
                                            <option value="" selected="" disabled="">Select SubCategory</option>

                                        </select>
                                    </div>
                                </div>


                            </div>
                        </div>
                </div>
                <hr>
                <!-- /////////////////////////////////  Second Line /////////////////////////////////////////////// -->

                <div class="box_general padding_bottom">
                    <div class="header_box version_2">
                        <div class="row">
                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Product Name (EN) </label>
                                    <input type="text" class="form-control" required name="product_name_en"
                                        value="{{ $products->product_name_en }}">
                                </div>
                            </div>



                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Product Name (NL) </label>
                                    <input type="text" class="form-control" required name="product_name_nl"
                                        value="{{ $products->product_name_nl }}">
                                </div>
                            </div>

                            <div class="col-md-2 center">
                                <div class="form-group">
                                    <label for="product_size_en">Product Size (EN)</label>
                                    <select name="product_size_en" class="form-control" required>
                                        <option value="{{ $products->id }}"
                                            {{ $products->id == $products->product_size_en ? 'selected' : '' }}>
                                            {{ $products->product_size_en }}</option>
                                        <option value="Big">Big</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Small">Small</option>
                                    </select>
                                </div>
                            </div>


                            <div class="col-md-2 center">
                                <div class="form-group">
                                    <label for="product_size_nl">Product Size (NL)</label>
                                    <select name="product_size_nl" class="form-control" required>
                                        <option value="{{ $products->id }}"
                                            {{ $products->id == $products->product_size_nl ? 'selected' : '' }}>
                                            {{ $products->product_size_nl }}</option>
                                        <option value="Groot">Groote</option>
                                        <option value="Medium">Medium</option>
                                        <option value="Klein">Klein</option>
                                    </select>
                                </div>
                            </div>

                        </div>


                    </div>

                    <!-- /////////////////////////////////  Third Line /////////////////////////////////////////////// -->

                    <div class="row my-3">

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Price</label>
                                <input type="text" class="form-control" required name="selling_price"
                                    value="{{ $products->selling_price }}">
                            </div>
                        </div>

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Discount</label>
                                <input type="text" class="form-control" required name="discount_price"
                                    value="{{ $products->discount_price }}">
                                @error('discount_price')
                                    <span class="text-danger">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Kitchen Type (Hot / Cold) </label>
                                <input type="text" class="form-control" required name="product_code"
                                    value="{{ $products->product_code }}" data-role="tagsinput">
                            </div>
                        </div>

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Ingredients / Sauses</label>
                                <input type="text" class="form-control" required name="ingredient_saus"
                                    value="{{ $products->ingredient_saus }}" data-role="tagsinput">
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_en">Product Size (EN)<span
                                        class="text-danger"></span></span></label>
                                <input type="text" name="product_size_en" class="form-control"
                                    value="{{ $products->product_size_en }}" data-role="tagsinput">
                            </div>
                        </div>

                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_nl">Product Size (Nl)<span
                                        class="text-danger"></span></span></label>
                                <input type="text" name="product_size_nl" class="form-control"
                                    value="{{ $products->product_size_nl }}" data-role="tagsinput">
                            </div>
                        </div>

                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_en">Tax Rate<span
                                        class="text-danger"></span></span></label>
                                <input type="text" value="{{$products->tax}}" name="tax" class="form-control" value=""
                                    data-role="tagsinput">
                            </div>
                        </div>
                    </div>


                    <!-- /////////////////////////////////  Forth Line /////////////////////////////////////////////// -->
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
                                    value="{{ $products->special_deals == 0 ? 'checked' : '' }}">
                                <label class="form-check-label" for="Veg">Veg</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="special_deals" id="Non-Veg"
                                    value="{{ $products->special_deals == 1 ? 'checked' : '' }}">
                                <label class="form-check-label" for="Non-Veg">Non-Veg</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="special_deals" id="Both"
                                    value="{{ $products->special_deals == 2 ? 'checked' : '' }}">
                                <label class="form-check-label" for="Both">Both</label>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <h6>Status </h6>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="Active"
                                    value="{{ $products->status == 1 ? 'checked' : '' }}">
                                <label class="form-check-label" for="Active">Active</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="status" id="Passive"
                                    value="{{ $products->status == 0 ? 'checked' : '' }}">
                                <label class="form-check-label" for="Passive">Passive</label>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- /////////////////////////////////  Forth Line /////////////////////////////////////////////// -->


                <div class="box_general padding_bottom">
                    <div class="header_box version_2">

                        <div class="row">
                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (EN)
                                    </label>
                                    <textarea class="form-control" required id="productdescription" name="long_descp_en" rows="4">{{ $products->long_descp_en }}</textarea>
                                </div>
                            </div>

                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (NL)
                                    </label>
                                    <textarea class="form-control" required id="productdescription" name="long_descp_nl" rows="4">{{ $products->long_descp_nl }}</textarea>
                                </div>
                            </div>
  
                            <div class="col-md-2 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Slug</label>
                                    <input type="text" value="{{$products->product_slug}}" class="form-control" required name="product_slug">

                                </div>
                            </div>

                        </div>


                    </div>
                </div>
                <!-- /////////////////////////////////  Fifth Line /////////////////////////////////////////////// -->

                <div class="box_general padding_bottom">
                    <div class="header_box version_2">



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



                        </div>
                    </div>
                </div>
                <!-- /////////////////////////////////  Sixth Line /////////////////////////////////////////////// -->





            </div>





            <!-- /////////////////////////////////  Fifth Line /////////////////////////////////////////////// -->



            <div class="row">
                <div class="text-xs-right">
                    <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Update Product">
                </div>

            </div>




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

                                    <form method="POST" action="{{ route('seller.update-product-image') }}"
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
    </div>

    </div>
    </form>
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
    </script>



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






    <script>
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
