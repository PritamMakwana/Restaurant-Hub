@extends('frontend.main_master')
@section('content')




@foreach($products as $product)
<h1>{{ $product->category_name }}</h1>

@foreach($products as $item)
@if ($product->category_id == $item->category_id)
<h5>{{ $item->product_name_en }}</h5>
<h5>{{ $item->selling_price }}</h5>
@endif

@endforeach
@endforeach





<main>

		<div class="page_header element_to_stick" style="margin-top: 100px">
		    <div class="container">
		    	<div class="row">
		    		<div class="col-xl-8 col-lg-7 col-md-7 d-none d-md-block">
		    			<div class="breadcrumbs">
				            <ul>
				                <li><a href="#">Home</a></li>
				                <li><a href="#">Category</a></li>
				                <li>Page active</li>
				            </ul>
		       	 		</div>
                            @php 
                            $restaurants = App\Models\Restaurant::where('status','1')->get();
                            @endphp
		        		<h1> {{ count($restaurants) }} restaurants are listed in Restaurant Hub.</h1>
		    		</div>
		    		<div class="col-xl-4 col-lg-5 col-md-5">
		    			<div class="search_bar_list">
							<input type="text" class="form-control" placeholder="Search again...">
							<input type="submit" value="Search">
						</div>
		    		</div>
		    	</div>
		    	<!-- /row -->		       
		    </div>
		</div>
		<!-- /page_header -->


<!-- /////////////////////// LEFT FILTER /////////////////////////////// -->

		<div class="container margin_30_40">			
			<div class="row">
				<aside class="col-lg-3" id="sidebar_fixed">
					<div class="clearfix">
					<div class="sort_select">
							<select name="sort" id="sort">
                                <option value="popularity" selected="selected">Sort by Popularity</option>
                                <option value="rating">Sort by Average rating</option>
                                <option value="date">Sort by newness</option>
                                <option value="price">Sort by Price: low to high</option>
                                <option value="price-desc">Sort by Price: high to low</option>
							</select>
						</div>
						<a href="#0" class="open_filters btn_filters"><i class="icon_adjust-vert"></i><span>Filters</span></a>
					</div>
					<div class="filter_col">
						<div class="inner_bt"><a href="#" class="open_filters"><i class="icon_close"></i></a></div>
						<div class="filter_type">
							<h4><a href="#filter_1" data-toggle="collapse" class="opened">Food Categories (Cuisines)</a></h4>
						
                            
                            <div class="collapse show" id="filter_1">
								<ul>
                                @php 
                                $food_categories = App\Models\FoodCategory::all();
                                $restaurants = App\Models\Restaurant::where('status','1')->get();
                                @endphp
								    <li>
                                        @foreach($food_categories as $foodcategory)
                                       <label class="container_check">{{ $foodcategory->foodcategory }} 
                                       
                                            <small> {{ count($restaurants) }} </small>
								            <input type="checkbox">
								            <span class="checkmark"></span>
								        </label>
                                       
                                        @endforeach
								    </li>
								</ul>
							</div>
							<!-- /filter_type -->
						                        
                        
                        </div>
						<!-- /filter_type -->
						<div class="filter_type">
							<h4><a href="#filter_2" data-toggle="collapse" class="closed">Rating</a></h4>
							<div class="collapse" id="filter_2">
								<ul>
								    <li>
								        <label class="container_check">Superb 9+ <small>06</small>
								            <input type="checkbox">
								            <span class="checkmark"></span>
								        </label>
								    </li>
								    <li>
								        <label class="container_check">Very Good 8+ <small>12</small>
								            <input type="checkbox">
								            <span class="checkmark"></span>
								        </label>
								    </li>
								    <li>
								        <label class="container_check">Good 7+ <small>17</small>
								            <input type="checkbox">
								            <span class="checkmark"></span>
								        </label>
								    </li>
								    <li>
								        <label class="container_check">Pleasant 6+ <small>43</small>
								            <input type="checkbox">
								            <span class="checkmark"></span>
								        </label>
								    </li>
								</ul>
							</div>
						</div>
						<!-- /filter_type -->
						<div class="filter_type">
							<h4><a href="#filter_3" data-toggle="collapse" class="closed">Distance</a></h4>
							<div class="collapse" id="filter_3">
                                <div class="distance"> Radius around selected destination <span></span> km</div>
								<div class="add_bottom_15"><input type="range" min="10" max="100" step="10" value="30" data-orientation="horizontal"></div>
							</div>
						</div>
						<!-- /filter_type -->
						<div class="filter_type">
							<h4><a href="#filter_4" data-toggle="collapse" class="closed">Price</a></h4>
							<div class="collapse" id="filter_4">
								<ul>
										<li>
											<label class="container_check">$0 — $50<small>11</small>
											  <input type="checkbox">
											  <span class="checkmark"></span>
											</label>
										</li>
										<li>
											<label class="container_check">$50 — $100<small>08</small>
											  <input type="checkbox">
											  <span class="checkmark"></span>
											</label>
										</li>
										<li>
											<label class="container_check">$100 — $150<small>05</small>
											  <input type="checkbox">
											  <span class="checkmark"></span>
											</label>
										</li>
										<li>
											<label class="container_check">$150 — $200<small>18</small>
											  <input type="checkbox">
											  <span class="checkmark"></span>
											</label>
										</li>
									</ul>
							</div>
						</div>
						<!-- /filter_type -->
						<div class="buttons">
							<a href="#0" class="btn_1 full-width">Filter</a>
						</div>
					</div>
				</aside>





<!-- //////////////////////////////// RESTAURANTS LISTING BEGINS ////////////////////////////////////////////////// -->





				<div class="col-9">
					<div class="row">
					@php 
					$restaurants = App\Models\Restaurant::where('status','1')->get();
					@endphp
					@foreach($restaurants as $restaurant)




					
						<div class="col-xl-4 col-lg-4 col-md-4 col-sm-4">
                        
						
				
							<div class="strip">
							    <figure>
							    	<span class="ribbon off"> {{ $restaurant->discount }}% Discount</span>
							        <img src="{{ asset($restaurant->res_image) }}" data-src="{{ asset($restaurant->res_image) }}" width="460" height="310" class="owl-lazy" alt="">
						       
								<a href="{{ url('product/restaurantpage/'.$restaurant->id) }}" class="strip_info">
							            
								<small>{{ $restaurant->category }}</small>
							            <div class="item_title">
							                <h3>{{ $restaurant->restaurantname }}</h3>
							                <small>{{ $restaurant->address }} , {{ $restaurant->postcode }} {{$restaurant->city }}</small>
							            </div>
									</a>
							    </figure>
								<div>
							    <ul>

							        <li><span class="take yes">Service :{{ $restaurant->serves }} </span> </li>
							        <li>
							        	<div class="score"><strong> 8.9</strong></div>
							        </li>
							        <li><span>Min. Order : {{ $restaurant->minimumorder }}€ </span> </li>
							     	
								</ul>

</div>

							</div>






						</div>
						<!-- /strip grid -->
						<!-- /strip grid -->
						@endforeach
					</div>




					<!-- /row -->
					<div class="pagination_fg">
					  <a href="#">&laquo;</a>
					  <a href="#" class="active">1</a>
					  <a href="#">2</a>
					  <a href="#">3</a>
					  <a href="#">4</a>
					  <a href="#">5</a>
					  <a href="#">&raquo;</a>
					</div>
				</div>
				
				<!-- /col -->
			</div>		
			
		</div>
		<!-- /container -->
		
	</main>
	<!-- /main -->





	

    <!-- COMMON SCRIPTS -->
    <script src="js/common_scripts.min.js"></script>
    <script src="js/common_func.js"></script>
    <script src="assets/validate.js"></script>

    <!-- SPECIFIC SCRIPTS -->
    <script src="js/sticky_sidebar.min.js"></script>
    <script src="js/specific_listing.js"></script>




@endsection