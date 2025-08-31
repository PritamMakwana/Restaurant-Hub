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
                <li class="breadcrumb-item active">Add Product</li>
            </ol>
           
            @if (session('success'))
                <div class="alert alert-success alert-dismissible face show" role="alert">
                    <strong>{{ session('success.message') }}</strong>
                    <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
            @endif



            <div class="col-md-12">
                <div class="form-group">

                    <form method="POST" action="{{ route('seller.dashboard.product.store') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="box_general padding_bottom">
                            <div class="header_box version_2">
                                <h2><i class="fa fa-map-marker"></i>Add Products</h2>
                            </div>

                            <!-- /////////////////////////////////  First Line /////////////////////////////////////////////// -->
                            <div class="row">
                                <div class="col-md-2 center">
                                    <div class="form-group">
                                        <label>Model Number</label>
                                        <input type="text" class="form-control" required name="model_nr" required>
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
                                        <label>Category Name</label>
                                        <select class="custom-select" name="category_name">
                                            <option value="" selected="" disabled="">Select Category </option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->category_name_en }}">
                                                    {{ $category->category_name_en }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-4 center">
                                    <div class="form-group">
                                        <label for="category">Select Category ID</label>
                                        <select class="custom-select" name="category_id" id="category-dropdown">
                                            <option value="" selected="" disabled="">Select same category as
                                                yoou selected in category</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}">{{ $category->category_name_en }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-4 center">
                                    <div class="form-group">
                                        <label for="category">Select Sub Category Name</label>
                                        <select name="subcategory_id" class="form-control">
                                            <option value="">Select SubCategory</option>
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
                                    <input type="text" class="form-control" required name="product_name_en" required>
                                </div>
                            </div>

                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Product Name (NL) </label>
                                    <input type="text" class="form-control" required name="product_name_nl">
                                </div>
                            </div>


                            <div class="col-md-4 center">
                                <div class="form-group">
                                    <label>Product Tags </label>
                                    <input type="text" class="form-control" required name="product_tags" value=""
                                        data-role="tagsinput">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- /////////////////////////////////  Third Line /////////////////////////////////////////////// -->

                    <div class="row my-3">

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Price</label>
                                <input type="text" class="form-control" required name="selling_price">
                            </div>
                        </div>

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Discount</label>
                                <input type="text" class="form-control" name="discount_price">
                            </div>
                        </div>


                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Kitchen Type (Hot / Cold) </label>
                                <input type="text" class="form-control" required name="product_code">
                            </div>
                        </div>

                        <div class="col-md-3 center">
                            <div class="form-group">
                                <label>Ingredients / Sauses</label>
                                <input type="text" class="form-control" required name="ingredient_saus" value=""
                                    data-role="tagsinput">
                            </div>
                        </div>

                    </div>

                    <div class="row">
                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_en">Product Size (EN)<span
                                        class="text-danger"></span></span></label>
                                <input type="text" name="product_size_en" class="form-control" value=""
                                    data-role="tagsinput">
                            </div>
                        </div>

                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_en">Product Size (Nl)<span
                                        class="text-danger"></span></span></label>
                                <input type="text" name="product_size_nl" class="form-control" value=""
                                    data-role="tagsinput">
                            </div>
                        </div>

                        <div class="col-md-4 center">
                            <div class="form-group">
                                <label for="product_size_en">Tax Rate<span
                                        class="text-danger"></span></span></label>
                                <input type="text" name="tax" class="form-control" value=""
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
                                    value="1">
                                <label class="form-check-label" for="checkbox_1">Special Offer</label>
                            </div>

                        </div>

                        <div class="col-md-2">
                            <h6>Hot Deals ? </h6>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="hot_deals" id="checkbox_3"
                                    value="1">
                                <label class="form-check-label" for="checkbox_3">Hot Deals </label>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <h6>Featured ? </h6>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="checkbox" name="featured" id="checkbox_4"
                                    value="1">
                                <label class="form-check-label" for="checkbox_4">Featured</label>
                            </div>
                        </div>


                        <div class="col-md-4">
                            <h6>Veggie / Non Veggie </h6>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="special_deals" id="Veg"
                                    value="0">
                                <label class="form-check-label" for="Veg">Veg</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="special_deals" id="Non-Veg"
                                    value="1">
                                <label class="form-check-label" for="Non-Veg">Non-Veg</label>
                            </div>

                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" name="special_deals" id="Both"
                                    value="2">
                                <label class="form-check-label" for="Both">Both</label>
                            </div>
                        </div>


                        <div class="col-md-2">
                            <div class="form-group">
                                <h6>Status </h6>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="Active"
                                        value="1">
                                    <label class="form-check-label" for="Active">Active</label>
                                </div>

                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="status" id="Passive"
                                        value="0">
                                    <label class="form-check-label" for="Passive">Passive</label>
                                </div>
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
                                    <textarea class="form-control" required id="productdescription" name="long_descp_en" rows="4"></textarea>
                                </div>
                            </div>


                            <div class="col-md-5 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Description (NL)
                                    </label>
                                    <textarea class="form-control" required id="productdescription" name="long_descp_nl" rows="4"></textarea>
                                </div>
                            </div>

                            <div class="col-md-2 center">
                                <div class="form-group">
                                    <label for="exampleFormControlTextarea1" class="form-label">Product Slug</label>
                                    <input type="text" class="form-control" required name="product_slug">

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

                                    <input type="file" name="product_thambnail" class="form-control" required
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
                                    <input type="file" name="multi_img[]" class="form-control" required multiple=""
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
                    <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Add Product">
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
                var url = "{{ route('subcategory-seller.ajax', ":id") }}";
                url = url.replace(':id', category_id);
                
                if (category_id) {
                    $.ajax({
                        url: url,
                        type: "GET",
                        dataType: "json",
                        success: function(data) {
                              
                            // var d = $('select[name="subcategory_id"]').empty();
                            $.each(data.subCategory, function(key, value) {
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
