@extends('admin.admin_master')
@section('admin')
@php

$footerdetail = App\Models\FooterDetails::find(1);
@endphp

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



                         
                        <div class="col-md-12">
                            <div class="form-group">
                                
                                <form method="POST" action="{{ route('product.store') }}" enctype="multipart/form-data">
                                @csrf
                                
                                <div class="box_general padding_bottom">
                                        <div class="header_box version_2">
                                            <h3><i class="fa fa-map-marker"></i>Company Details</h3>
                                            <hr>
                                            <h2><i class="fa fa-map-marker"></i>Header Detials</h2>
                                        </div>
                                    
                                                <div class="row">
                                                    <div class="col-md-2 center">
                                                        <div class="form-group">
                                                            <label>Header Logo</label>
                                                            <input type="text" class="form-control" name="platform_logo" value="{{ $footerdetail->platform_logo }}" required>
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
                                                            <input type="text" class="form-control" name="company_name" value="{{ $footerdetail->company_name }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Address (Street Name)</label>
                                                            <input type="text" class="form-control" name="street_name" value="{{ $footerdetail->street_name }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Postcode and City Name</label>
                                                            <input type="text" class="form-control" name="postcode_city" value="{{ $footerdetail->postcode_city }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Telephone Number</label>
                                                            <input type="text" class="form-control"name="tel_number" value="{{ $footerdetail->tel_number }}" required>
                                                        </div>
                                                    </div>

                                                <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Official Email</label>
                                                            <input type="text" class="form-control" name="email" value="{{ $footerdetail->email }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Company Register Number</label>
                                                            <input type="text" class="form-control" name="company_registernr" value="{{ $footerdetail->company_registernr }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>VAT (BTW) Number</label>
                                                            <input type="text" class="form-control" name="vat_nr" value="{{ $footerdetail->vat_nr }}" required>
                                                        </div>
                                                    </div>

                                                    <div class="col-md-3 center">
                                                        <div class="form-group">
                                                            <label>Edition Year</label>
                                                            <input type="text" class="form-control" name="edition_year" value="{{ $footerdetail->edition_year }}" required>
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
                                                <form>
                                                    <textarea id="editor1" name="terms_condition" value="{{ $footerdetail->terms_condition }}" rows="15" cols="80">
                                                    {{ $footerdetail->terms_condition }}
                                                    </textarea>
                                                </form>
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
                                                <form>
                                                    <textarea id="editor2" name="privacy_policy" value="{{ $footerdetail->privacy_policy }}" rows="15" cols="80">
                                                        {{ $footerdetail->privacy_policy }}
                                                    </textarea>
                                                </form>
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
                                                <form>
                                                    <textarea id="editor3" name="takeaway_delivery_info" value="{{ $footerdetail->takeaway_delivery_info }}" rows="15" cols="80">
                                                    {{ $footerdetail->takeaway_delivery_info }}
                                                    </textarea>
                                                </form>
                                                </div>
                                            </div>
                                        </div>

                                    
                                    
                                    
                                    </div>
                                

           
                                        <div class="row">
                                            <div class="text-xs-right">
	                                            <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Update">					 
						                    </div>
                                        </div>
                
                                </div>
                            </div>
                        </div>



                        
        </div>
                    </form>
</div>
              



@endsection







