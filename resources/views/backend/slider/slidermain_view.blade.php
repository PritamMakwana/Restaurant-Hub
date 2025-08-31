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


        <div class="col-12">
            <p class="align-right">
                @haveaccess('add.restaurant')
                <button class="btn btn-success"><a href="{{ route('add.restaurant') }}" class="text-white">Basic
                        Info</a></button>
                @endhaveaccess
                @haveaccess('add.open')
                <button class="btn btn-danger"><a href="{{ route('add.open') }}" class="text-white">Opening Hours
                    </a></button>
                @endhaveaccess
                @haveaccess('add.otherdetails')
                <button class="btn btn-danger"><a href="{{ route('add.otherdetails') }}" class="text-white">Other
                        Details </a></button>
                @endhaveaccess
                <button class="btn btn-info"><a href=" " class="text-white">Total Sliders {{ count($sliders) }}
                    </a></button>
            </p>
        </div>




        <div class="box_general padding_bottom">
            <div class="header_box version_2">
                <h2><i class="fa fa-map-marker"></i>Main Slider List</h2>
            </div>


            <div class="row">
                <div class="col-md-8">
                    <div class="form-group">
                        <label>Main Slider List</label>
                        <div class="card mb-3">

                            <div class="card-header">
                                <i class="fa fa-table"></i>Slider Table
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Title</th>
                                                <th>Description</th>
                                                <th>Image</th>
                                                <th style="width:100px">Status</th>
                                                <th style="width:210px">Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($sliders as $item)
                                            <tr role="row" class="odd">
                                                <td>
                                                    @if($item->title == NULL)
                                                    <span class="badge badge-pill badge-danger">No Title</span>
                                                    @else
                                                    {{ $item->title }}
                                                    @endif
                                                </td>

                                                <td>
                                                    @if($item->slider_des == NULL)
                                                    <span class="badge badge-pill badge-danger">No Description</span>
                                                    @else
                                                    {{ $item->slider_des }}
                                                    @endif
                                                </td>

                                                <td><img src="{{ asset($item->slider) }}"
                                                        style="width:150px; height:70px;"> </td>


                                                <td>
                                                    @if($item->status == 1)
                                                    <span class="badge badge-pill badge-success">Active</span>
                                                    @else
                                                    <span class="badge badge-pill badge-danger">Inactive</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @haveaccess('slider.edit')
                                                    <a href="{{ route('slider.edit',$item->id) }}" class="btn btn-info"
                                                        title="Edit Data"><i class="fa fa-pencil"></i> </a>
                                                    @endhaveaccess
                                                    @haveaccess('slider.delete')
                                                    <a href="{{ route('slider.delete',$item->id) }}"
                                                        class="btn btn-danger" title="Delete Data" id="delete"> <i
                                                            class="fa fa-trash"></i></a>
                                                    @endhaveaccess
                                                    @haveaccess('viewsliderdetails')
                                                    <a href="{{ route('viewsliderdetails',$item->id) }}"
                                                        class="btn btn-primary" title="Slider Details Data"><i
                                                            class="fa fa-eye"></i> </a>
                                                    @endhaveaccess
                                                    @if($item->status == 1)
                                                    @haveaccess('slider.inactive')
                                                    <a href=" {{ route('slider.inactive',$item->id) }}"
                                                        class="btn btn-danger" title="InActive Now"><i
                                                            class="fa fa-arrow-down"></i> </a>
                                                    @endhaveaccess
                                                    @else
                                                    @haveaccess('slider.active')
                                                    <a href="{{ route('slider.active',$item->id) }}"
                                                        class="btn btn-success" title="Active Now"><i
                                                            class="fa fa-arrow-up"></i> </a>
                                                    @endhaveaccess
                                                    @endif
                                                </td>
                                                @endforeach
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                @haveaccess('slider.store')
                <div class="col-md-4">
                    <div class="form-group">
                        <form method="POST" action="{{ route('slider.store') }}" enctype="multipart/form-data">
                            @csrf
                            <div class="box_general padding_bottom">
                                <div class="header_box version_2">
                                    <h2><i class="fa fa-map-marker"></i>Add Slider</h2>
                                </div>
                                <div class="row">

                                    <div class="col-md-12 center">
                                        <div class="form-group">
                                            <label>Slider Title</label>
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
                                            <label class="form-label">Product Image Upload </label>
                                            <input type="file" name="slider" class="form-control">
                                        </div>

                                    </div>


                                    <div class="text-xs-center">
                                        <input class="btn_1 medium" type="submit" value="Add Slider"></input>
                                    </div>
                                </div>

                            </div>
                        </form>
                    </div>
                </div>
                @endhaveaccess
            </div>



        </div>






        @endsection