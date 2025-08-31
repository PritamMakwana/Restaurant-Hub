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




            <div class="col-md-4">
                <div class="form-group">

                    {{-- <form method="POST" action="{{ route('foodcategory.update') }}" enctype="multipart/form-data">
                        @csrf --}}

                    <input type="hidden" name="id" value="{{ $food_categories->id }}">
                    <input type="hiddren" name="old_image" value="{{ $food_categories->fc_image }}">

                    <div class="box_general padding_bottom">

                        <div class="header_box version_2">
                            <h2><i class="fa fa-map-marker"></i>Update Food (Dish) Category</h2>
                        </div>


                        <div class="row">

                            <div class="col-md-12 center">
                                <div class="form-group">
                                    <label>Enter Food Category Name</label>
                                    <input type="text" class="form-control" name="foodcategory"
                                        value="{{ $food_categories->foodcategory }}">
                                </div>
                                @error('foodcategory')
                                    <span class="text-danger white">{{ $message }} </span>
                                @enderror
                            </div>



                            <div class="col-md-12 center">
                                <div class="form-group">
                                    <label>Average Price</label>
                                    <input type="text" class="form-control" name="fc_averageprice"
                                        value="{{ $food_categories->fc_averageprice }}">
                                </div>
                            </div>




                            <div class="col-md-12">
                                <div class="form-group">
                                    <h6>Featured Category ? </h6>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="fc_features" id="Active"
                                            value="{{ $food_categories->fc_features == '1' ? 'Active' : '' }}">
                                        <label class="form-check-label" for="Active">Yes</label>
                                    </div>


                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="radio" name="fc_features" id="Passive"
                                            value="{{ $food_categories->fc_features == '1' ? 'Active' : '' }}">
                                        <label class="form-check-label" for="Passive">No</label>
                                    </div>
                                </div>
                            </div>



                            <div class="col-md-12 center">
                                <div class="form-group">
                                    <label class="form-label">Update Category Image</label>
                                    <input type="file" name="fc_image" class="form-control">
                                    @error('fc_image')
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>


                            </div>



                            <div class="text-xs-center">
                                <button class="btn_1 medium" type="submit">Update Food Category</button>
                            </div>
                        </div>

                    </div>
                    </form>
                </div>
            </div>

        </div>

    </div>
@endsection
