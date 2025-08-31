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
                <li class="breadcrumb-item active">Slider</li>
            </ol>


            <div class="col-12" >
	<p class="align-right">
<button class="btn btn-success" ><a href="{{ route('add.restaurant') }}" class="text-white">Basic Info</a></button>
<button class="btn btn-danger" ><a href="{{ route('add.open') }}" class="text-white">Opening Hours </a></button>  
<button class="btn btn-danger" ><a href="{{ route('add.otherdetails') }}" class="text-white">Other Details </a></button>  
<button class="btn btn-info" ><a href="{{ route('view-mainslider') }}" class="text-white">Total Sliders {{ count($sliders) }} </a></button>  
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
                    <h2><i class="fa fa-map-marker"></i>Main Slider View</h2>
                </div>
                
                
                <div class="row">
                    
                    <div class="col-md-8">
                        <div class="form-group">
                            <label>Main Sliders</label>
                            
                            <div class="card mb-3">
        <div class="card-header">
          <i class="fa fa-table"></i>Slider Table</div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
              <thead>
                <tr>
                  <th>S.N.</th>
                  <th>Slider Image</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              
              <tbody>

                @foreach($sliders as $item)

                    <tr>
                    <td>{{ $sliders->firstItem()+$loop->index }}</td>
                    <td><img src="{{ asset($item->slider) }}" style="width:90px; height:50px;"> </td>
                    <td>{{ $item->title }}</td>
                    <td>{{ $item->slider_des }}</td>
                    <td>
						@if($item->status == 1)
							<span class="badge badge-pill badge-success">Active</span>
						@else
							<span class="badge badge-pill badge-danger">Inactive</span>
						@endif
					</td>
                   <td>
                            <a href="{{ route('slider.edit',$item->id) }}" class="btn btn-info" title="Edit Data"><i class="fa fa-pencil"></i> </a>
                            <a href="{{ route('slider.delete',$item->id) }}" class="btn btn-danger" title="Delete Data" id="delete"> <i class="fa fa-trash"></i></a>
                            <a href="{{ route('slider.edit',$item->id) }}" class="btn btn-primary" title="Product Details Data"><i class="fa fa-eye"></i> </a>
        
                                @if($item->status == 1)
                                    <a href="{{ route('slider.inactive',$item->id) }}" class="btn btn-danger" title="InActive Now"><i class="fa fa-arrow-down"></i> </a>
                                @else
                                    <a href="{{ route('slider.active',$item->id) }}" class="btn btn-success" title="Active Now"><i class="fa fa-arrow-up"></i> </a>
                                @endif
                        </td>
                @endforeach     
                    </tr>
                
            </table>
          </div>
          
          

        </div>

      </div>



            </div>
                </div>
                    
                        <div class="col-md-4">
                            <div class="form-group">
                                
                            <form method="POST" action="{{ route('slider.store') }}" enctype="multipart/form-data">
                        @csrf
                                
                                <div class="box_general padding_bottom">
                                    <div class="header_box version_2">
                                        <h2><i class="fa fa-map-marker"></i>Add Main Slider</h2>
                                    </div>
                                    
                                    
                                        <div class="row">


                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    
                                                    <label>Slider Title </label>
                                                    <input type="text" class="form-control" name="title">
                                                </div>
                                            </div>
                                            
                                          
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Slider Description</label>
                                                    <input type="text" class="form-control" name="slider_des">
                                                </div>
                                            </div>
                                        
                                            <div class="col-md-12 center">
                                                <div class="form-group">
                                                    <label>Insert Image</label>
                                                    <input type="file" class="form-control" name="slider" required>
                                                </div>
                                            </div>

                                                                                        
                                            <div class="text-xs-center">
                                                <button class="btn_1 medium" type="submit" >Add Slider</button>
                                            </div>
                                        </div>
                
                                    </div>
                                </div>
                            </div>
                        
                        </div>
                    </form>
                </div>

               








@endsection