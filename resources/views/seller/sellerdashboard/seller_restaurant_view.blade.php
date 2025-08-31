@extends('seller.seller_master')
@section('seller')



@if ($sellerID == $restaurants->seller_id)


{{ $restaurants->restaurantname }}






<div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Merchant Dashboard</li>
            </ol>


            <div class="col-12" >
                <p class="align-right">
                <button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Merchant Restaurant</a></button>
                <button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
                <button class="btn btn-danger" ><a href="{{ route('view.deliverypostcode') }}" class="text-white">Delivery Postcodes </a></button>  
                </p>


        </div>

            
        <div class="box_general padding_bottom">
            <div class="header_box version_2">
                <h2><i class="fa fa-file"></i>Basic info</h2>
            </div>
                <form method="POST" action="{{ route('seller.restaurant.update', $restaurants->id) }}" enctype="multipart/form-data">
                @csrf
                <div class="row">
                   
                    <input type="hidden" name="id" value="{{ $restaurants->id }}">
							<div class="col-md-4 center">
                                <div class="form-group">
                                 
                                    <label>Select Merchant ID </label>
                                    <select class="custom-select" name="ownerid">
                                        <option value="{{ $restaurants->seller_id }}" selected>{{ $restaurants->seller_id }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4 center">
                                <div class="form-group">
                                 
                                    <label>Select Merchant (Seller Name) </label>
                                    <select class="custom-select" name="ownername">
                                        <option value="{{ $restaurants->ownername }}" selected>{{ $restaurants->ownername }}</option>
                                    </select>
                                </div>
                            </div>

                            <div class="col-md-4">
                                <div class="form-group">
                                    <label>Restaurant Name * </label>
                                    <input type="text" class="form-control" value="{{ $restaurants->restaurantname }}" name="restaurantname" value="{{ $restaurants->restaurantname }}" readonly>
                                    <!-- @error('restaurant_name')
                                        <span class="text-danger">{{ $message }} </span>
                                        @enderror -->
                                </div>
                            </div>
                    

                            <div class="col-md-4 center">
                                <div class="form-group">
                                 
                                    <label>Select Food (Dish) Category</label>
                                    <select class="custom-select" name="category">
                                        <option value="">Select Category</option>
                                        @php 
                                        $food_categories = App\Models\FoodCategory::orderBy('foodcategory','asc')->get();
                                        @endphp
                                        @foreach($food_categories as $item)
                                        <option value="{{ $item->foodcategory }}"  {{$restaurants->food_category_id == $item->id ? 'selected': ''}}>{{ $item->foodcategory }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>


                            <div class="col-md-4 center">
                                <div class="form-group">
                                 
                                    <label>Select Food (Dish) Category ID</label>
                                    <select class="custom-select" name="food_category_id">
                                        <option value="">Select Category</option>
                                        @php 
                                        $food_categories = App\Models\FoodCategory::orderBy('foodcategory','asc')->get();
                                        @endphp
                                        @foreach($food_categories as $item)
                                        <option value="{{ $item->id }}" {{$restaurants->food_category_id == $item->id ? 'selected': ''}}>{{ $item->foodcategory }}</option>
                                        @endforeach
                                    </select>
                                </div>

                            </div>



                </div>
                <!-- /row-->
           
                <!-- /row-->



                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Phone *</label>
                            <input type="text" class="form-control" name="phone" value="{{ $restaurants->phone }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Web site (Optional)</label>
                            <input type="text" class="form-control" name="website" value="{{ $restaurants->website }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Email </label>
                            <input type="email" class="form-control" name="email" value="{{ $restaurants->email }}" readonly>
                        </div>
                    </div>
                </div>
                <!-- /row-->
                <div class="row">

                     <div class="col-md-4">
                        <div class="form-group">
                            <label>BTW (VAT) Nr. </label>
                            <input type="text" class="form-control" name="btw" value="{{ $restaurants->btw }}" readonly>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Facebook link (Optional)</label>
                            <input type="text" class="form-control" name="facebook" value="{{ $restaurants->facebook }}" readonly>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Twitter link (Optional)</label>
                            <input type="text" class="form-control" name="twitter" value="{{ $restaurants->twitter }}" readonly>
                        </div>
                    </div>
                   
                </div>

                               
            </div>
            <!-- /box_general-->
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Location</h2>
                </div>
                
                
                <div class="row">
                    
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Address</label>
                            <input type="text" class="form-control" name="address" value="{{ $restaurants->address }}"  >
                        </div>
                    </div>

    <!-- ///////////////////// Post Code //////////////////////////////////////// -->
                    <div class="col-md-3 center">
                        <div class="form-group">
                            
                            <label>Select Postcode</label>
                            <input type="text" class="form-control" name="postcode" value="{{ $restaurants->postcode }}"  >   
                            </div>
                    </div>

<!--  /////////////////////////// City //////////////////////////////////////////// -->


                  <div class="col-md-3 center">
                        <div class="form-group">
                        <label>Select City</label>
							<input type="text" class="form-control" name="city" value="{{ $restaurants->city }}"  >     
						</div>
                    </div>


                                       
                </div>
                <!-- /row-->
            </div>

                                            





               
            <!--  ======================== Other Info ================ -->
             

            <div class="box_general padding_bottom">
                        <div class="header_box version_2">
                            <h2><i class="bi bi-truck"></i>Take Away / Delivery Time Slot</h2>
                        </div>
                <div class="row">
                    <div class="col-md-12">
                       
                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-4">
                                            <h6>Opening Hour</h6>
                                            <div class="form-group">
											<input type="text" class="form-control" name="delivery_start_time" value="{{ $restaurants->delivery_start_time }}"  >
                                                
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                                <h6>Delivery Slot Interval</h6>
                                            <div class="form-group">
                                                <input type="text" class="form-control" name="delivery_gap" value="{{ $restaurants->delivery_gap }}"  >

                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                             <h6>Closing Time</h6>
                                            <div class="form-group">
                                                
												<input type="text" class="form-control" name="delivery_end_time" value="{{ $restaurants->delivery_end_time }}"  >
											</div>
                                        </div>
                                        
                                        
                                        <div class="col-md-2">
                                           
                                            
                                        </div>
                                    </div>
                                </td>
                            </tr>
                        </table>
    
                    </div>
                </div>
                <!-- /row-->
            </div>
            <!-- /box_general-->
                

<!-- /////////////////// Preparation Time //////////////////////////// -->


<div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="bi bi-alarm"></i>Preparation & Delivery Time</h2>
                </div>
                <div class="row">
                    <div class="col-md-12">
                       
                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">
                                        <div class="col-md-3">
                                        <h6>Preparation Time</h6>
                                            <div class="form-group">
											<input type="text" class="form-control" name="preparationtime" value="{{ $restaurants->preparationtime }}"  >     
                                            
                                            </div>
                                        </div>

                                       



                                        <div class="col-md-3">
                                        <h6>Delivery Time</h6>
                                            <div class="form-group">
                                            <input type="text" class="form-control" name="deliverytime" value="{{ $restaurants->deliverytime }}"  >     

                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                        <h6>Minimum Order</h6>
                                            <div class="form-group">
                                            <input type="text" class="form-control" name="minimumorder" value="{{ $restaurants->minimumorder }}"  >     
											</div>
                                        </div>



                                    </div>
                                </td>
                            </tr>
                        </table>
                
                    </div>
                </div>
                <!-- /row-->
            </div>

<!-- ///////////////////////////// Preparation Time End //////////////////////////////////////// -->

<!-- ///////////////////////////// Other Details Begins //////////////////////////////////////// -->


<div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="bi bi-box-arrow-in-down-right"></i>Other Details</h2>
                </div>
                <div class="row">
                    <div class="col-md-12">
                       
                        <table style="width:100%;">
                            <tr>
                                <td>
                                    <div class="row">
                                        
                                    <div class="col-md-4">
                                        <label class="form-label">Delivery Distance</label>
                                        <input value="{{ $restaurants->delivery_distance }}" placeholder="Enter Delivery Distance In KM" name="delivery_distance" class="form-control" type="number">
                                    </div>                                

                                        <div class="col-md-2">
                                             <h6>Deliver By</h6>
                                            <div class="form-group">
                                            	<input type="text" class="form-control" name="deliverby" value="{{ $restaurants->deliverby }}"  >         
                                            </div>
                                        </div>
                                        
                                        

                                        <div class="col-md-4">
                                             <h6>Serve Type (Restaurant / Take Away / Delivery)</h6>
                                            <div class="form-group">
											<input type="text" class="form-control" name="serves" value="{{ $restaurants->serves }}"  >          
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                        <h6>Is Popular ? </h6>
                                        <div class="form-check form-check-inline">
                                            <input {{ ($restaurants->ispopular == '1') ? 'checked' : '' }} class="form-check-input" type="radio" name="ispopular" id="Yes" value="{{ $restaurants->ispopular }}">
                                            <label class="form-check-label" for="Yes">Yes</label>
                                        </div>

                                        <div class="form-check form-check-inline">
                                            <input {{ ($restaurants->ispopular == '0') ? 'checked' : '' }} class="form-check-input" type="radio" name="ispopular" id="No" value="{{ $restaurants->ispopular }}">
                                            <label class="form-check-label" for="No">No</label>
                                        </div>
                                    </div>>


                                        <div class="col-md-2">
                                             <h6>Discount</h6>
                                            <div class="form-group">
                                                <input type="text" name="discount" class="form-control" value="{{ $restaurants->discount }}">
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                        <h6>Delivery Discount</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Delivery Discount" name="delivery_discount_percentage" value="{{ $restaurants->delivery_discount_percentage }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <h6>Takeaway Discount</h6>
                                        <div class="form-group">
                                            <input type="text" class="form-control" placeholder="Takeaway Discount" name="takeaway_discount_percentage" value="{{ $restaurants->takeaway_discount_percentage }}">
                                        </div>
                                    </div>
                                    <div class="col-md-2">
                                        <h6>Status </h6>
                                        <div class="form-check form-check-inline">
                                            <input {{ ($restaurants->status == '1') ? 'checked' : '' }} class="form-check-input" type="radio" name="status" id="Active" value="{{ $restaurants->status }}">
                                            <label class="form-check-label" for="Active">Active</label>
                                        </div>
                                        <div class="form-check form-check-inline">
                                            <input {{ ($restaurants->status == '0') ? 'checked' : '' }} class="form-check-input" type="radio" name="status" id="Passive" value="{{ $restaurants->status }}">
                                            <label class="form-check-label" for="Passive">Passive</label>
                                        </div>
                                    </div>



                                    </div>
                                </td>
                            </tr>
                        </table>
                        
                    </div>
                </div>
                <!-- /row-->
            </div>

<!------------------------------- Other Details Ends -------------------------------- -->

<!------------------------------- Image Upload Begins  -------------------------------- -->
<div class="box_general padding_bottom">
                            <div class="header_box version_2">                                             



                                                <div class="row">
                                                    <div class="col-md-5 center">
                                                        <div class="form-group">
                                                            <label class="form-label">Restaurant Thumbnail Image Upload </label>
                                                            
                                                            <input type="file" name="res_image" class="form-control" value="{{ $restaurants->res_image }}" onChange="mainThamUrl(this)" >
                                                        </div>
														<img src="{{ asset($restaurants->res_image ) }}" style="width:180px; height:80px;">
                                                    </div>


                                                    <div class="col-md-1 center">
                                                        <div class="form-group">
                                                        </div>
                                                    </div>


                                                    <div class="col-md-5 center">
                                                        <div class="form-group">
                                                            <label class="form-label">Restaurant Banner Image </label>
                                                            <input type="file" name="res_bannerimage" class="form-control" onChange="bannermainThamUrl(this)" >
                                                        </div>
                                                        <img src="{{ asset($restaurants->res_bannerimage ) }}" style="width:180px; height:80px;">
                                                    </div>

                                        
                                                                                                   
                                                </div>
</div>
</div>


           
            <div class="text-xs-right">
                <button type="submit" class="btn_1 medium position-relative" type="button" style="z-index:1">OK</button>
            </div>
            <!-- <p><a href="#0" class="btn_1 medium">Save</a></p> -->
</form>
</div>
        
        <!-- /.container-fluid-->
</div>








<script type="text/javascript">
	function mainThamUrl(input){
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e){
				$('#mainThmb').attr('src',e.target.result).width(100).height(100);
			};
			reader.readAsDataURL(input.files[0]);
		}
	}	
</script>



<script type="text/javascript">
	function bannermainThamUrl(input){
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e){
				$('#bannermainThmb').attr('src',e.target.result).width(100).height(100);
			};
			reader.readAsDataURL(input.files[0]);
		}
	}	
</script>

@endif
@endsection























 