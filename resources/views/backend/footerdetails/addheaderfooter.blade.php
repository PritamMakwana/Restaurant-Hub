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
            <li class="breadcrumb-item active">Add Header & Footer</li>
        </ol>




        <div class="col-md-12">
            <div class="form-group">
                @if (!checkAccess('headerfooter.store'))
                <p class="text-danger">Access Restricted: Your current permissions do not allow this action. Please
                    consult with your administrator if you require access.</p>
                @endif

                <form method="POST" action="{{ route('headerfooter.store') }}" enctype="multipart/form-data">
                    @csrf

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
                                    <input type="file" class="form-control" name="platform_logo"
                                        onChange="mainThamUrl(this)">
                                </div>
                                <img src="" id="mainThmb">
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Favicon Icon</label>
                                    <input type="file" class="form-control" name="favicon_icon"
                                        onChange="mainThamUrl1(this)">
                                </div>
                                <img src="" id="mainThmb1">
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Website Title </label>
                                    <input type="text" class="form-control" name="title" required>
                                </div>
                            </div>

                            <div class="col-md-12 center">
                                <div class="form-group">
                                    <label>Meta Description </label>
                                    <textarea type="textarea" class="form-control" name="meta_des" rows="3"
                                        required></textarea>
                                </div>
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Main Slider Text Main Head </label>
                                    <input type="text" class="form-control" name="bannertext_header1" required>
                                </div>
                            </div>
                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Main Slider Text Sub Head </label>
                                    <input type="text" class="form-control" name="bannertext_header2">
                                </div>
                            </div>


                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Main Dishes Text Header 1</label>
                                    <input type="text" class="form-control" name="maindishes_courselText1" required>
                                </div>
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Main Dishes Text Header 2</label>
                                    <input type="text" class="form-control" name="maindishes_courselText2">
                                </div>
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Popular Restaurant Main-header</label>
                                    <input type="text" class="form-control" name="popular_restaurantText1" required>
                                </div>
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Popular Restaurant Sub-header</label>
                                    <input type="text" class="form-control" name="popular_restaurantText2">
                                </div>
                            </div>


                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Categories Main Head</label>
                                    <input type="text" class="form-control" name="top_categories1" required>
                                </div>
                            </div>

                            <div class="col-md-6 center">
                                <div class="form-group">
                                    <label>Categories Sub Head</label>
                                    <input type="text" class="form-control" name="top_categories2">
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
                                    <input type="text" class="form-control" name="company_name" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Address (Street Name)</label>
                                    <input type="text" class="form-control" name="street_name" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Postcode and City Name</label>
                                    <input type="text" class="form-control" name="postcode_city" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Telephone Number</label>
                                    <input type="text" class="form-control" name="tel_number" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Official Email</label>
                                    <input type="text" class="form-control" name="email" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Company Register Number</label>
                                    <input type="text" class="form-control" name="company_registernr" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>VAT (BTW) Number</label>
                                    <input type="text" class="form-control" name="vat_nr" required>
                                </div>
                            </div>

                            <div class="col-md-3 center">
                                <div class="form-group">
                                    <label>Edition Year</label>
                                    <input type="text" class="form-control" name="edition_year" required>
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

                                    <textarea id="editor1" name="terms_condition" rows="15" cols="80">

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
                                    <textarea id="editor2" name="privacy_policy" rows="15" cols="80">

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

                                    <textarea id="editor3" name="takeaway_delivery_info" rows="15" cols="80">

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