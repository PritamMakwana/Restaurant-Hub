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


                       
                                            
            <div class="box_general padding_bottom">
                <div class="header_box version_2">
                    <h2><i class="fa fa-map-marker"></i>Main Slider Edit</h2>
                </div>
                
                
                <div class="row">
                    <div class="col-md-12">
                        <div class="form-group">
                                <label>Main Slider Details Page</label>
                            <div class="card mb-3">
                            
                                <div class="card-header">
                                    <i class="fa fa-table"></i>Slider Details Page
                                </div>
                                <div class="card-body">
                                    

                                <div class="col-md-8">
                                <div class="form-group">
                                    
                $foreach($slider as $sliders)                
                                        <div class="box_general padding_bottom">
                                                <div class="header_box version_2">
                                                    <h2><i class="fa fa-map-marker"></i>Main Slider Details Page</h2>
                                                </div>
                                                <div class="row">
                                
                                                    <div class="col-md-12 center">
                                                        <div class="form-group">
                                                            <label>Slider Title</label>
                                                            <input type="text" class="form-control" name="title" value="{{ $sliders->title }}">
                                                        </div>
                                                    </div>
                                                
                                                    <div class="col-md-12 center">
                                                        <div class="form-group">
                                                            <label>Slider Description</label>
                                                            <input type="text" class="form-control" name="slider_des" value="{{ $sliders->slider_des }}">
                                                        </div>
                                                    </div>
                                                    
                                                    <div class="col-md-12 center">
                                                        <div class="form-group">
                                                            <label class="form-label"> Slider Image </label>
                                                                <input type="file" name="slider" class="form-control">
                                                            @error('slider')
                                                            <span class="text-danger"> {{ $message }}</span>
                                                            @enderror
                                                        </div>
                                                            
                                                    </div>    


                                                    <div class="text-xs-center">
                                                        <button class="btn_1 medium" type="submit" ><a href="{{ route('view-mainslider') }}">Back</a></button>
                                                    </div>
                                                </div>
                        
                                        </div>                       
                                    </form>
                                </div>
                            </div>





                                </div>
                            </div>
                        </div>
                    </div>
                    
                        
                          
            </div>
        
           
                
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


@endsection
