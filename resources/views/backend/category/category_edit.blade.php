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

                    <form method="POST" action="{{ route('category.update', $categories->id) }}"
                        enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $categories->id }}">
                        <input type="hidden" name="old_image" value="{{ $categories->category_icon }}">

                        <div class="box_general padding_bottom">
                            <div class="header_box version_2">
                                <h2><i class="fa fa-map-marker"></i>Edit Categories</h2>
                            </div>


                            <div class="row">
                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Seller ID</label>
                                        <select class="custom-select" name="seller_id">
                                            <option value="" selected="" disabled="">Select Seller Id</option>
                                            @php
                                                $sellers = App\Models\Seller::orderBy('name', 'asc')->get();
                                            @endphp
                                            @foreach ($sellers as $item)
                                                <option value="{{ $item->id }}">{{ $item->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Restaurant Id</label>
                                        <select class="custom-select" name="restaurant_id" value="restaurant_id">
                                            <option value="" selected="" disabled="">Select Restaurant Id
                                            </option>
                                            @php
                                                $restaurants = App\Models\Restaurant::orderBy(
                                                    'restaurantname',
                                                    'asc',
                                                )->get();
                                            @endphp
                                            @foreach ($restaurants as $item)
                                                <option value="{{ $item->id }}"
                                                    {{ $categories->restaurant_id == $item->id ? 'selected' : '' }}>
                                                    {{ $item->restaurantname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>


                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Restaurant Name</label>
                                        <select class="custom-select" name="restaurant_name" value="restaurant_name">
                                            <option value="" selected="" disabled="">Select Restaurant Name
                                            </option>
                                            @php
                                                $restaurants = App\Models\Restaurant::orderBy(
                                                    'restaurantname',
                                                    'asc',
                                                )->get();
                                            @endphp
                                            @foreach ($restaurants as $item)
                                                <option value="{{ $item->restaurantname }}"
                                                    {{ $categories->restaurant_name == $item->restaurantname ? 'selected' : '' }}>
                                                    {{ $item->restaurantname }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>



                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Category Name (EN)</label>
                                        <input type="text" class="form-control" name="category_name_en"
                                            value="{{ $categories->category_name_en }}">
                                    </div>
                                </div>

                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Category Name (NL)</label>
                                        <input type="text" class="form-control" name="category_name_nl"
                                            value="{{ $categories->category_name_nl }}">
                                    </div>
                                </div>

                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Category Name (FR)</label>
                                        <input type="text" class="form-control" name="category_name_fr"
                                            value="{{ $categories->category_name_fr }}">
                                    </div>
                                </div>

                                <div class="col-md-12 center">
                                    <div class="form-group">
                                        <label>Category Image</label>
                                        <input type="file" class="form-control" name="category_icon">
                                        @error('category_icon')
                                            <span class="text-danger">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="text-xs-center">
                                    <button class="btn_1 medium" type="submit">Update Category</button>
                                </div>
                            </div>

                        </div>
                </div>
            </div>

        </div>
        </form>
    </div>
@endsection
