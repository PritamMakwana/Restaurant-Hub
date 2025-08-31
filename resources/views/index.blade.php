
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
<button class="btn btn-danger" ><a href="{{ route('form.new') }}" class="text-white">Delivery Postcodes </a></button>  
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
     

                              
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Sub SubCategories List</h2>
                </div>
                
                
                <div class="row">
                    
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Sub Categories</label>
                            
                            <div class="card mb-3">
        <div class="card-header">
          <i class="fa fa-table"></i>Sub SubCategories Table</div>
        <div class="card-body">
          <div class="table-responsive">
      
         

        </div>
        <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
      </div>





            </div>
                </div>
                    
                        <div class="col-md-4">
                            <div class="form-group">
                                
                            <form method="POST" action="{{ route('subsubcategory.store') }} " enctype="multipart/form-data">
                        @csrf
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add Sub SubCategory</h2>
                                    </div>
                                    
                                    
                                        <div class="row">


                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Select Category Name</label>
                                                    <select class="custom-select" name="category_id">
                                                        <option value="" selected="" disabled="">Select Category</option>
                                                        @foreach($categories as $category)
                                                        <option value="{{ $category->id }}">{{ $category->category_name_en }}</option>
                                                        @endforeach
                                                        </select>
                                                       
                                                </div>

                                            </div>
                                            
            

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Select Sub Category Name</label>
                                                    <select class="custom-select" name="subcategory_id">
                                                        <option value="" selected="" disabled="">Select Sub Category</option>
                                                        
                                                        </select>
                                                    
                                                       
                                                </div>

                                            </div>

                                            
                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Sub SubCategory Name (EN)</label>
                                                    <input type="text" class="form-control" name="subsubcategory_name_en" required>
                                                </div>
                                            </div>
                                        
                                                                                                                               
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Add Sub SubCategory</button>
                                            </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>



                <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.3.7/js/bootstrap.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" ></script>

                

    <script>
		jQuery(document).ready(function(){
			jQuery('#categoris').change(function(){
				let cid=jQuery(this).val();
				jQuery('#sub_sub_categories').html('<option value="">Select City</option>')
				jQuery.ajax({
					url:'/getState',
					type:'post',
					data:'cid='+cid+'&_token={{csrf_token()}}',
					success:function(result){
						jQuery('#sub_categories').html(result)
					}
				});
			});
			
			jQuery('#sub_categories').change(function(){
				let sid=jQuery(this).val();
				jQuery.ajax({
					url:'/getCity',
					type:'post',
					data:'sid='+sid+'&_token={{csrf_token()}}',
					success:function(result){
						jQuery('#sub_sub_categories').html(result)
					}
				});
			});
			
		});
			
		</script>



@endsection







