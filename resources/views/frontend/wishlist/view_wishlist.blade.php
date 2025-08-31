@extends('frontend.main_master')
@section('content')
<main>
	
<!-- //////////////////////////// Restaurant MENU TAB  /////////////////////////////////////  -->
<br><br><br><br><br><br>

<div class="container">
        <div><h5 align-text:>WishList Page</h5></div>	              
		    <div class="row">
		        <div class="col-lg-8">

                    <div class="body-content">
                        <div class="container">
                            <div class="my-wishlist-page">
                                <div class="row">
                                    <div class="col-md-12 my-wishlist">
                        
                                        <div class="table-responsive">
                                            <table class="table">
                                                <thead>
                                                    <tr>
                                                        <th colspan="4" class="heading-title">My Wishlist</th>
                                                    </tr>
                                                </thead>

                                                <tbody id="wishlist">
                                                


                                                    
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>			
                                </div><!-- /.row -->
                            </div><!-- /.sigin-in-->
                        </div>
                    </div>
                </div>


                
            
        		@include('frontend.restaurantpage.rightside_add_cart')
            </div>
</div>
	

</main>

	
@endsection




