@extends('admin.admin_master')
@section('admin')

@php

$footerdetail = App\Models\FooterDetails::get();
@endphp


<div class="content-wrapper">
    <div class="container-fluid">
            <!-- Breadcrumbs-->
            <ol class="breadcrumb">
                <li class="breadcrumb-item">
                    <a href="#">Dashboard / </a>
                </li>
                <li class="breadcrumb-item active">Add listing</li>
            </ol>
        <div class="col-12" >
           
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
                            <h2><i class="fa fa-map-marker"></i>Company Details</h2>
                        </div>
                        
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group">
                                        <label>Company Details</label>
                                            <div class="card mb-3">
                                                <div class="card-header">
                                                    <i class="fa fa-table"></i>Categories Table</div>
                                                        <div class="card-body">
                                                            <div class="table-responsive">
                                                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                                                    <thead>
                                                                        <tr>
                                                                        <th>Image</th>    
                                                                        <th>Company Name Name</th>
                                                                            <th>Address</th>
                                                                            <th>Email</th>
                                                                            <th>VAT</th>
                                                                            <th>Action</th>
                                                                        </tr>
                                                                    </thead>

                                                                    <tbody>
                                                                        @foreach($footerdetail as $item)

                                                                        <tr>
                                                                            <td><img src="{{ asset($item->platform_logo) }}" style="width:140px; height:70px;"> </td>
                                                                            <td>{{ $item->company_name }}</td>
                                                                            <td>{{ $item->street_name }}, {{ $item->postcode_city }}</td>
                                                                            <td>{{ $item->email }}</td>
                                                                             <td>{{ $item->vat_nr }}</td>
                                                                            <td>
                                                                                @haveaccess('headerfooter.edit')
                                                                                <a href="{{ route('headerfooter.edit',$item->id) }}" class="btn btn-info">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                                                                        <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                                                                        <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5v11z"/>
                                                                                    </svg>
                                                                                </a>
                                                                                @endhaveaccess
                                                                                                                    
                                                                                <a href="" class="btn btn-danger" id="delete">
                                                                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-trash" viewBox="0 0 16 16">
                                                                                        <path d="M5.5 5.5A.5.5 0 0 1 6 6v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm2.5 0a.5.5 0 0 1 .5.5v6a.5.5 0 0 1-1 0V6a.5.5 0 0 1 .5-.5zm3 .5a.5.5 0 0 0-1 0v6a.5.5 0 0 0 1 0V6z"/>
                                                                                        <path fill-rule="evenodd" d="M14.5 3a1 1 0 0 1-1 1H13v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V4h-.5a1 1 0 0 1-1-1V2a1 1 0 0 1 1-1H6a1 1 0 0 1 1-1h2a1 1 0 0 1 1 1h3.5a1 1 0 0 1 1 1v1zM4.118 4 4 4.059V13a1 1 0 0 0 1 1h6a1 1 0 0 0 1-1V4.059L11.882 4H4.118zM2.5 3V2h11v1h-11z"/>
                                                                                    </svg>
                                                                                </a>

                                                                                <a href="" class="btn btn-success"><i class="bi bi-pc-display-horizontal"></i> 
                                                                                </a>
                                                                            </td>
                                                                        </tr>
                                                                        @endforeach     
                                                                    </tbody>                
                                                                </table>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection