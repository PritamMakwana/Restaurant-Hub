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
                    <h2><i class="fa fa-map-marker"></i>Edit Sub SubCategory</h2>
                </div>
                
                
               
                    
                        <div class="col-md-4">
                            <div class="form-group">
                                
                            <form method="POST" action="{{ route('subsubcategory.update') }}" enctype="multipart/form-data">
                        @csrf

                        <input type="hidden" name="id" value="{{ $subsubcategories->id }}">
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Edit Sub SubCategory</h2>
                                    </div>
                                    
                                    
                                        <div class="row">


                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Select Category Name</label>
                                                    <select class="custom-select" name="category_id">
                                                        <option value="" selected="" disabled="">Select Category</option>
                                                        @foreach($categories as $category)
                                                        <option value="{{ $category->id }}" {{ $category->id == $subsubcategories->category_id ? 'selected':'' }} >{{ $category->category_name_en }}</option>
                                                        @endforeach
                                                        </select>
                                                       
                                                </div>

                                            </div>
                                            
            

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Select Sub Category Name</label>
                                                    <select name="subcategory_id" class="form-control"  >
			                                            <option value="" selected="" disabled="">Select SubCategory</option>
                                                        @foreach($subcategories as $subsub)
			                                                <option value="{{ $subsub->id }}" {{ $subsub->id == $subsubcategories->subcategory_id ? 'selected':'' }} >{{ $subsub->subcategory_name_en }}</option>	
			                                            @endforeach                                     
                                                    </select>
                                                </div>

                                            </div>

                                            
                                            
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Sub SubCategory Name (EN)</label>
                                                    <input type="text" class="form-control" name="subsubcategory_name_en" value="{{ $subsubcategories->subsubcategory_name_en }}">
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Sub SubCategory Name (NL)</label>
                                                    <input type="text" class="form-control" name="subsubcategory_name_nl" value="{{ $subsubcategories->subsubcategory_name_nl }}">
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Description (EN)</label>
                                                    <textarea class="form-control" name="subsubcategory_des_en" id="exampleFormControlTextarea1" rows="3" value="{{ $subsubcategories->subsubcategory_des_en }}"></textarea>
                                                </div>
                                            </div>

                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Description (NL)</label>
                                                    <textarea class="form-control" name="subsubcategory_des_nl" id="exampleFormControlTextarea2" rows="3" value="{{ $subsubcategories->subsubcategory_des_nl }}"></textarea>
                                                </div>
                                            </div>

                                                                                        
                                            <div class="text-xs-right">
	                                            <input type="submit" class="btn btn-rounded btn-primary mb-5" value="Update Category">					 
						                    </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>

               


                <script type="text/javascript">
      $(document).ready(function() {
        $('select[name="category_id"]').on('change', function(){
            var category_id = $(this).val();
            if(category_id) {
                $.ajax({
                    url: "{{  url('/subsubcategory/subcategory/ajax') }}/"+category_id,
                    type:"GET",
                    dataType:"json",
                    success:function(data) {
                       var d =$('select[name="subcategory_id"]').empty();
                          $.each(data, function(key, value){
                              $('select[name="subcategory_id"]').append('<option value="'+ value.id +'">' + value.subcategory_name_en + '</option>');
                          });
                    },
                });
            } else {
                alert('danger');
            }
        });
    });
    </script>




@endsection