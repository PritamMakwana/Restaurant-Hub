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
</p>


</div>
<form method="POST" action="{{ route('otherdetails.store') }} ">
    @csrf
    <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-clock-o"></i>Opening Hours</h2>
                </div>
                
                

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
                                                <input type="text" name="delivery_start_time" class="form-control" placeholder="Opening Time">
                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                                <h6>Delivery Slot Interval</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_gap" class="form-control" placeholder="Interval Time">
                                            </div>
                                        </div>


                                        <div class="col-md-4">
                                             <h6>Closing Time</h6>
                                            <div class="form-group">
                                                <input type="text" name="delivery_end_time" class="form-control" placeholder="Closing Time">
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
                                                
                                            <select class="custom-select" name="preparationtime">
                                                <option selected>Select Preparation Time</option>
                                                <option value="15:00 min">15:00 min</option>
                                                <option value="20:00 min">20:00 min</option>
                                                <option value="25:00 min">25:00 min</option>
                                                <option value="30:00 min">30:00 min</option>
                                                <option value="40:00 min">40:00 min</option>
                                                <option value="45:00 min">45:00 min</option>
                                                <option value="50:00 min">50:00 min</option>
                                                <option value="60:00 min">60:00 min</option>
                                                </select>
                                            </div>
                                        </div>

                                       



                                        <div class="col-md-3">
                                        <h6>Delivery Time</h6>
                                            <div class="form-group">
                                            <select class="custom-select" name="deliverytime">
                                                <option selected>Select Delivery Time</option>
                                                <option value="15:00 min">15:00 min</option>
                                                <option value="20:00 min">20:00 min</option>
                                                <option value="25:00 min">25:00 min</option>
                                                <option value="30:00 min">30:00 min</option>
                                                <option value="40:00 min">40:00 min</option>
                                                <option value="45:00 min">45:00 min</option>
                                                <option value="50:00 min">50:00 min</option>
                                                <option value="60:00 min">60:00 min</option>
                                                </select>

                                            </div>
                                        </div>


                                        <div class="col-md-3">
                                        <h6>Minimu Order</h6>
                                            <div class="form-group">
                                            <select class="custom-select" name="minimumorder">
                                                <option selected>Select Minimum Order</option>
                                                <option value="10.00 ">15.00 min</option>
                                                <option value="20.00 min">20.00 min</option>
                                                <option value="25.00 min">25.00 min</option>
                                                <option value="30.00 min">30.00 min</option>
                                                
                                                </select>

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
                                        
                                                                       

                                        <div class="col-md-2">
                                             <h6>Deliver By</h6>
                                            <div class="form-group">
                                                
                                            <select class="custom-select" name="deliverby">
                                                <option selected>Deliver By</option>
                                                <option value="Admin">Admin</option>
                                                <option value="Merchant">Merchant</option>
                                            </select>

                                            </div>
                                        </div>
                                        
                                        

                                        <div class="col-md-4">
                                             <h6>Serve Type (Restaurant / Take Away / Delivery</h6>
                                            <div class="form-group">
                                                
                                            <select class="custom-select" name="serves">
                                                <option selected>Service By</option>
                                                <option value="Merchant">Take Away</option>
                                                <option value="Merchant">Delivery </option>
                                                <option value="Merchant">Take Away & Delivery </option>
                                                <option value="Merchant">Restaurant & Delivery </option>
                                                <option value="restaurant">Restaurant</option>
                                                <option value="Merchant">Restaurant & Take Away </option>
                                                <option value="Merchant">Restaurant, Take Away & Delivery </option>

                                            </select>

                                            </div>
                                        </div>


                                        <div class="col-md-2">
                                           <h6>Is Popular ? </h6>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="ispopular" id="Yes" value="Yes">
                                                <label class="form-check-label" for="Yes">Yes</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="ispopular" id="No" value="No">
                                                <label class="form-check-label" for="No">No</label>
                                            </div>
                                        </div>


                                       
                                        <div class="col-md-2">
                                           <h6>Status </h6>
                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status" id="Active" value="Active">
                                                <label class="form-check-label" for="Active">Active</label>
                                            </div>

                                            <div class="form-check form-check-inline">
                                                <input class="form-check-input" type="radio" name="status" id="Passive" value="Passive">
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






            


    </div>
         



    





















         



           
               
                               
                   
                       
                        
        
                   
                
                <!-- /row-->
           



<!------------------------------- Payment Details Begins -------------------------------- -->







<!------------------------------- Payment Details Begins -------------------------------- -->
                <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="bi bi-box-arrow-in-down-right"></i>Delivery Postcodes</h2>
                                </div>
                                
                                
                                <div class="row">
                                    <div class="col-md-12">
                                        <table id="pricing-list-container" style="width:100%;">
                                        <tr class="pricing-list-item">
                                            <td>
                                                <div class="row">
                                                    <div class="col-md-2">
                                                        <h6>Delivery Postcode</h6>
                                                            <div class="form-group">
                                                                <input type="text" name="delivery_postcode" class="form-control">
                                                            </div>
                                                    </div>

                                    
                                                    <div class="col-md-2">
                                                            <h6>City Name</h6>
                                                        <div class="form-group">
                                                            <input type="text" name="delivery_city" class="form-control">
                                                        </div>
                                                    </div>


                                    
                                                    <div class="col-md-2">
                                                            <h6>Minimum Order Amount</h6>
                                                        <div class="form-group">
                                                            <input type="text" name="min_amt" class="form-control">
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <a href="#0" class="btn_1 gray add-pricing-list-item"><i class="fa fa-fw fa-plus-circle"></i>Add Item</a>    
                                                        </div>
                                                    </div>

                                                    <div class="col-md-2">
                                                        <div class="form-group">
                                                            <a class="delete" href="#"><i class="fa fa-fw fa-remove-circle"></i>Remove Item</a>
                                                        </div>

                                                    </div>
                                                </div>         
                                            </td>
                                        </tr>
                                        </table>
                                    </div>
                                    </div>
                    </div>
                            
            <div class="text-xs-right">
                <input type="submit" class="btn_1 medium" value="Save">
            </div>
            <!-- <p><a href="#0" class="btn_1 medium">Save</a></p> -->

          


</form>
        </div>






        
        
        <!-- /.container-fluid-->
    </div>




















@endsection