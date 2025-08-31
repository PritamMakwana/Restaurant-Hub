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
                                
                            <form method="POST" action="{{ route('citypost.update') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="id" value="{{ $city_postcodes->id }}">

                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add City & Post Code</h2>
                                    </div>
                                    
                                    
                                        <div class="row">
                                            
                                            
                                        <div class="col-md-12">
                                             <h6>Select the Country</h6>
                                            <div class="form-group">
                                                
                                            <select class="custom-select" name="country">
                                                <option selected>Select Country</option>
                                                <option value="Belgium">Belgium</option>
                                                <option value="Nederlands">Nederlands </option>
                                                <option value="France">France </option>
                                                <option value="Nepal">Nepal</option>
                                                <option value="Ghana">Ghana</option>
                                                <option value="Portugal">Portugal </option>
                                                                                        </select>

                                            </div>
                                        </div>


                                    
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter the City Name</label>
                                                    <input type="text" class="form-control" name="city" value="{{ $city_postcodes->city }}">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Postcode</label>
                                                    <input type="text" class="form-control" name="postcode" value="{{ $city_postcodes->postcode }}">
                                                </div>
                                            </div>

                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <h6>City & Postcode Status </h6>
                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status" id="Active" value="1">
                                                            <label class="form-check-label" for="Active">Active</label>
                                                        </div>

                                                        <div class="form-check form-check-inline">
                                                            <input class="form-check-input" type="radio" name="status" id="Passive" value="0">
                                                            <label class="form-check-label" for="Passive">Passive</label>
                                                        </div>
                                                </div>
                                            </div>

                                            
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Update City & Postcode</button>
                                            </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>






@endsection