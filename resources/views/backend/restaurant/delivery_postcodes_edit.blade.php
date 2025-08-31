@extends('admin.admin_master')
@section('admin')

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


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

</p>


</div>


            
               @if(session('success')) 
               <div class="alert alert-success alert-dismissible face show" role="alert">
                   <strong> {{ session('success') }} </strong>
                   <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                       <span aria-hidden="true">&times;</span>
                    </button>
               </div>
               @endif
     

                              
                        <div class="col-md-4">
                            <div class="form-group">
                                
                            <form method="POST" action="{{ route('store.deliverypostcode') }}" enctype="multipart/form-data">
                        @csrf
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Adding Delivery PostCodes</h2>
                                    </div>
                                    
                                    
                                        <div class="row">


                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                               
                                                <label>Select Restaurant Name</label>
                                                <select class="custom-select" name="restaurant_name" value="{{ $delivery_postcodes->restaurantname }}">
                                                    <option value="{{ $delivery_postcodes->restaurantname }}">{{ $delivery_postcodes->restaurantname }}</option>
                                                  
                                                @php 
                                                $restaurants = App\Models\Restaurant::orderBy('restaurantname','asc')->get();
                                                @endphp
                                                    @foreach($restaurants as $item)
                                                    
                                                    <option value="{{ $item->restaurantname }}">{{ $item->restaurantname }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>
                                            
            
                                    
                                        <div class="col-md-12 center">
                                            <div class="form-group">
                                               
                                                <label>Restaurant ID</label>
                                                <select class="custom-select" name="restaurant_id" value="{{ $delivery_postcodes->restaurantname }}">
                                                    <option value="" selected="" >Select as same above selected Restaurant</option>
                                                  
                                                @php 
                                                $restaurants = App\Models\Restaurant::orderBy('restaurantname','asc')->get();
                                                @endphp
                                                    @foreach($restaurants as $item)
                                                    

                                                




                                                    <option value="{{ $item->id }}">{{ $item->restaurantname }}</option>
                                                    @endforeach
                                                </select>

                                            </div>
                                        </div>


                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Delivery Postcode</label>
                                                    <input type="text" class="form-control" name="postcode" value="{{ $delivery_postcodes->postcode }}">
                                                </div>
                                            </div>


                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter City Name</label>
                                                    <input type="text" class="form-control" name="city" value="{{ $delivery_postcodes->city }}">
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Enter Minimum Order</label>
                                                    <input type="text" class="form-control" name="min_order" value="{{ $delivery_postcodes->min_order }}">
                                                </div>
                                            </div>

                                            
                                            

                                                                                        
                                            <div class="text-xs-right">
	                                            <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Update Delivery Postcodes">					 
						                    </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>

               




@endsection