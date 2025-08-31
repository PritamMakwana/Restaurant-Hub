@extends('admin.admin_master')
@section('admin')

<!-- @php
$headerfooter = App\Models\FooterDetails::find(1);
@endphp -->
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>


<div class="content-wrapper">
        <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcru
                mb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add Header & Footer</li>
            </ol>

                         
                        <div class="col-md-12">
                            <div class="form-group">
                                

                            <form method="POST" action="{{ route('headerfooter.update',$headerfooter->id) }}" enctype="multipart/form-data">
                        @csrf
                        
                                
                                    <input type="hidden" name="id" value="{{ $headerfooter->id }}">
                                    <input type="hidden" name="old_image" value="{{ $headerfooter->platform_logo }}">

                                                                      


                               
                                <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h3><i class="fa fa-map-marker"></i>Company Details</h3>
                                            <hr>
                                            <h2><i class="fa fa-map-marker"></i>Header Detials</h2>
                                        </div>
                                    
                                                <div class="row">
                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Header Logo</label>
                                                            <input type="file" class="form-control" name="platform_logo" onChange="mainThamUrl(this)" value="{{ $headerfooter->platform_logo }}">
                                                        </div>
                                                        <img src="" id="mainThmb">
                                                    </div>

                                                    <!-- <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Favicon Icon(16x16 pixels)</label>
                                                            <input type="file" class="form-control" name="favicon_icon" onChange="mainThamUrl1(this)">
                                                        </div>
                                                        <img src="" id="mainThmb1">
                                                    </div> -->

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Website Title </label>
                                                            <input type="text" class="form-control" name="title" value="{{ $headerfooter->title }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-12 center">
                                                        <div class="form-group">
                                                            <label>Meta Description </label>
                                                            <textarea type="textarea" class="form-control" name="meta_des"  rows="3" value="{{ $headerfooter->meta_des }}"></textarea>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Main Slider Text Main Head </label>
                                                            <input type="text" class="form-control" name="bannertext_header1" value="{{ $headerfooter->bannertext_header1 }}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Main Slider Text Sub Head </label>
                                                            <input type="text" class="form-control" name="bannertext_header2" value="{{ $headerfooter->bannertext_header2 }}">
                                                        </div>
                                                    </div>


                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Main Dishes Text Header 1</label>
                                                            <input type="text" class="form-control" name="maindishes_courselText1" value="{{ $headerfooter->maindishes_courselText1 }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Main Dishes Text Header 2</label>
                                                            <input type="text" class="form-control" name="maindishes_courselText2" value="{{ $headerfooter->maindishes_courselText2 }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Popular Restaurant Main-header</label>
                                                            <input type="text" class="form-control" name="popular_restaurantText1" value="{{ $headerfooter->popular_restaurantText1 }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Popular Restaurant Sub-header</label>
                                                            <input type="text" class="form-control" name="popular_restaurantText2" value="{{ $headerfooter->popular_restaurantText2 }}">
                                                        </div>
                                                    </div>


                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Categories Main Head</label>
                                                            <input type="text" class="form-control" name="top_categories1" value="{{ $headerfooter->top_categories1 }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-6 center">
                                                        <div class="form-group">
                                                            <label>Categories Sub Head</label>
                                                            <input type="text" class="form-control" name="top_categories2" value="{{ $headerfooter->top_categories2 }}">
                                                        </div>
                                                    </div>

                                                </div>
                                </div>
                           

                                                     
                                
                                <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                           <h2><i class="fa fa-map-marker"></i>Footer Detials</h2>
                                        </div>
                                    
                                                <div class="row">
                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Company (Platform Name)</label>
                                                            <input type="text" class="form-control" name="company_name" value="{{ $headerfooter->company_name }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Address (Street Name)</label>
                                                            <input type="text" class="form-control" name="street_name" value="{{ $headerfooter->street_name }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Postcode and City Name</label>
                                                            <input type="text" class="form-control" name="postcode_city" value="{{ $headerfooter->postcode_city }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Telephone Number</label>
                                                            <input type="text" class="form-control"name="tel_number" value="{{ $headerfooter->tel_number }}">
                                                        </div>
                                                    </div>

                                                <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Official Email</label>
                                                            <input type="text" class="form-control" name="email" value="{{ $headerfooter->email }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Company Register Number</label>
                                                            <input type="text" class="form-control" name="company_registernr" value="{{ $headerfooter->company_registernr }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>VAT (BTW) Number</label>
                                                            <input type="text" class="form-control" name="vat_nr" value="{{ $headerfooter->vat_nr }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Edition Year</label>
                                                            <input type="text" class="form-control" name="edition_year" value="{{ $headerfooter->edition_year }}">
                                                        </div>
                                                    </div>


                                               </div>
                                    </div>

                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                           <h2><i class="fa fa-map-marker"></i>Social Network Links</h2>
                                        </div>
                                    
                                                <div class="row">
                                                    <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Facebook</label>
                                                            <input type="text" class="form-control" name="facebook" value="{{ $headerfooter->facebook }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Twitter</label>
                                                            <input type="text" class="form-control" name="twitter" value="{{ $headerfooter->twitter }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Instagram</label>
                                                            <input type="text" class="form-control" name="instagram" value="{{ $headerfooter->instagram }}">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Youtube</label>
                                                            <input type="text" class="form-control"name="youtube" value="{{ $headerfooter->youtube }}">
                                                        </div>
                                                    </div>

                                                <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Tiktok</label>
                                                            <input type="text" class="form-control" name="tiktok" value="{{ $headerfooter->tiktok }}">
                                                        </div>
                                                </div>

                                                <div class="col-md-4 center">
                                                        <div class="form-group">
                                                            <label>Powered by WebLink</label>
                                                            <input type="text" class="form-control" name="powered_weblink" value="{{ $headerfooter->powered_weblink }}">
                                                        </div>
                                                </div>

                                                
                                            
                                            </div>
                                    </div>


                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h2><i class="fa fa-map-marker"></i>Google Maps Links Code </h2>
                                        </div>
                                        <div class="col-12">          
                                            <div class="box">
                                                <div class="box-body">
                                                
                                                    <textarea id="editor" name="googlemap_link"  rows="5" cols="80" value="{{ $headerfooter->googlemap_link }}">
                                                    
                                                    </textarea>
                                                
                                                </div>
                                            </div>
                                        </div>
                                    </div>


                                    <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h2><i class="fa fa-map-marker"></i>Terms & Conditions</h2>
                                        </div>
                                        <div class="col-12">          
                                            <div class="box">
                                                <div class="box-body">
                                                
                                                    <textarea id="editor1" name="terms_condition"  rows="15" cols="80" value="{{ $headerfooter->terms_condition }}">
                                                    {{ $headerfooter->terms_condition }}
                                                    </textarea>
                                                
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    


                                        <div class="box_general padding_bottom">
                                            <div class="header_box version_2">
                                                <h2><i class="fa fa-map-marker"></i>Privacy Policy</h2>
                                            </div>

                                        <div class="col-12">          
                                            <div class="box">
                                                <div class="box-body">
                                                <textarea id="editor2" name="privacy_policy" rows="15" cols="80" value="{{ $headerfooter->privacy_policy }}">
                                                {{ $headerfooter->privacy_policy }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>
</div>
                                    


                                <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h2><i class="fa fa-map-marker"></i>Take Away & Delivery Info</h2>
                                        </div>    
                                    <div class="col-12">          
                                            <div class="box">
                                                <div class="box-body">
                                                
                                                    <textarea id="editor3" name="takeaway_delivery_info" rows="15" cols="80" value="{{ $headerfooter->takeaway_delivery_info }}">
                                                    {{ $headerfooter->takeaway_delivery_info }}
                                                    </textarea>
                                                </div>
                                            </div>
                                        </div>

                                    
                                    
                                    
                                    </div>
                                

           
                                        <div class="row">
                                            <div class="text-xs-right">
	                                            <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Save">					 
						                    </div>
                                        </div>
                
                                </div>
                            </div>
                        </div>



                        
        </div>
                    </form>
</div>
              


<script type="text/javascript">
	function mainThamUrl(input){
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e){
				$('#mainThmb').attr('src',e.target.result).width(320).height(70);
			};
			reader.readAsDataURL(input.files[0]);
		}
	}	


    function mainThamUrl1(input){
		if (input.files && input.files[0]) {
			var reader = new FileReader();
			reader.onload = function(e){
				$('#mainThmb1').attr('src',e.target.result).width(48).height(48);
			};
			reader.readAsDataURL(input.files[0]);
		}
	}	




</script>


@endsection







