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


            <div class="col-12" >
	<p class="align-right">
<button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
<button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
<button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>  
<button class="btn btn-danger" ><a href="{{ route('form.new') }}" class="text-white">Delivery Postcodes </a></button>  
</p>


</div>





                    
                        <div class="col-md-4">
                            <div class="form-group">
                                
                            <form method="POST" action="{{ route('subcategory.update') }}" enctype="multipart/form-data">
                        @csrf
                        <input type="hidden" name="id" value="{{ $subcategory->id }}">

                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Edit Sub Category</h2>
                                    </div>
                                    
                                    
                                        <div class="row">

                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Select Category Name</label>
                                                    <select class="custom-select" name="category_id">
                                                        <option value="" selected="" disabled="">Select Category</option>
                                                        @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ $category->id == $subcategory->category_id ? 'selected': '' }} >
                                                            {{ $category->category_name_en }}</option>
                                                        @endforeach
                                                        </select>
                                                </div>

                                            </div>

                                            
                                            
                                         
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Sub Category Name (EN)</label>
                                                    <input type="text" class="form-control" name="subcategory_name_en" value="{{ $subcategory->subcategory_name_en }}">
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Sub Category Name (NL)</label>
                                                    <input type="text" class="form-control" name="subcategory_name_nl" value="{{ $subcategory->subcategory_name_nl }}">
                                                </div>
                                            </div>

                                                                                       
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Update Sub Category</button>
                                            </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>

               








@endsection