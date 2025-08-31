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
                <h2><i class="fa fa-map-marker"></i>User Lists</h2>
            </div>


            <div class="row">

                <div class="col-md-12">
                    <div class="form-group">
                        <label>User List </label>

                        <div class="card mb-3">
                            <div class="card-header">
                                <i class="fa fa-table"></i>User List Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>S.N.</th>
                                                <th>User Name</th>
                                                <th>User Email</th>
                                                <th>User Address</th>
                                                <th>User Telephone</th>
                                                <th>User (Customer) Status</th>
                                                <th>Action</th>
                                                
                                            </tr>
                                        </thead>

                                        <tbody>



                                            @foreach($customer_addresses as $item)
                                            @foreach($users as $user)

                                            <tr>
                                            @if($item->userable_id == $user->id )

                                                <td>{{ $item->name }}</td>
                                                <td>{{ $user->email }}</td>
                                                <td>{{ $item->address_register }} {{ $item->postcode_register }} {{ $item->city_register }}</td>
                                                <td>{{ $user->phone }}</td>
                                                                                             <td>
                                                    @if($user->status == 1)
                                                    <span class="badge badge-pill badge-success">Active</span>
                                                    @else
                                                    <span class="badge badge-pill badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    
                                                @if($user->status == 1)
                                                    @haveaccess('customer.inactive')
                                                    <a href="{{ route('customer.inactive',$user->id) }}" class="btn btn-danger" title="InActive Now"><i class="fa fa-arrow-down"></i> </a>
                                                    @else
                                                    @haveaccess('customer.active')
                                                    <a href="{{ route('customer.active',$user->id) }}" class="btn btn-success" title="Active Now"><i class="fa fa-arrow-up"></i> </a>
                                                    @endif
                                                </td>
                                               
                                                
                                                
                                                @endif
                                               

                                            </tr>
                                            @endforeach
                                            @endforeach
                                            </tr>

                                    </table>
                                </div>

                               

                            </div>
                            <div class="card-footer small text-muted">Updated yesterday at 11:59 PM</div>
                        </div>





                    </div>
                </div>

            
            </div>
            </form>
        </div>


        <script type="text/javascript">
            function mainThamUrl(input) {
                if (input.files && input.files[0]) {
                    var reader = new FileReader();
                    reader.onload = function(e) {
                        $('#mainThmb').attr('src', e.target.result).width(100).height(100);
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            }
        </script>





        @endsection