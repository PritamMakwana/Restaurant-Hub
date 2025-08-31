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
        @php
        $restaurants = App\Models\Restaurant::orderBy('restaurantname','asc')->get();
        $openingshours = App\Models\Openingshour::orderBy('restaurantname','asc')->get();
        @endphp

        <div class="col-12">
            <p class="align-right">
                @haveaccess('all.restaurant')
                <button class="btn btn-success"><a href="{{ route('all.restaurant') }}" class="text-white">View All
                        Restaurant </a></button>
                @endhaveaccess
                @haveaccess('all.open')
                <button class="btn btn-danger"><a href="{{ route('all.open') }}" class="text-white">View Payment and
                        Opening Hours </a></button>
                @endhaveaccess
                @haveaccess('view.deliverypostcode')
                <button class="btn btn-danger"><a href="{{ route('view.deliverypostcode') }}" class="text-white">View
                        Delivery Postcode</a></button>
                @endhaveaccess
                <button class="btn btn-success"><a href="" class="text-white">Total Restaurants : {{ count($restaurants)
                        }} </a></button>

            </p>
        </div>




        <div class="col-12">

            <div class="box">
                <!--	
<div class="box-header with-border">
     <h5 class="box-title">Restaurant Lists</h5>
   </div>
    /.box-header -->
                <div class="box-body">
                    <div class="table-responsive">
                        <div id="example1_wrapper" class="dataTables_wrapper container-fluid dt-bootstrap4">
                            <div class="row">
                                <div class="col-sm-12 col-md-6">
                                    <div class="dataTables_length" id="example1_length"><label>Show <select
                                                name="example1_length" aria-controls="example1"
                                                class="form-control form-control-sm">
                                                <option value="10">10</option>
                                                <option value="25">25</option>
                                                <option value="50">50</option>
                                                <option value="100">100</option>
                                            </select> entries</label></div>
                                </div>
                                <div class="col-sm-12 col-md-6">
                                    <div id="example1_filter" class="dataTables_filter"><label>Search:<input
                                                type="search" class="form-control form-control-sm" placeholder=""
                                                aria-controls="example1"></label></div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12">
                                    <table id="example1" class="table table-bordered table-striped dataTable"
                                        role="grid" aria-describedby="example1_info">
                                        <thead>
                                            <tr role="row">



                                                <th>Restaurant Name</th>
                                                <th>Payment Method </th>
                                                <th>Admin Fee</th>
                                                <th>Delivery Fee</th>
                                                <th>Feature P. fee</th>
                                                <th>Special offer</th>
                                                <th width="180px">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>











                                            @foreach($openingshours as $item)

                                            <tr role="row" class="odd">
                                                @foreach($restaurants as $restaurant)
                                                @if($restaurant->id == $item->restaurant_id)

                                                <td class="sorting_1"> {{ $restaurant->restaurantname }} </td>


                                                <td>{{ $item->payment_type }}</td>
                                                <td>{{ $item->admin_commission }}</td>
                                                <td>{{ $item->delivery_commission }}</td>
                                                <td>{{ $item->featured_promocost }}</td>
                                                <td>{{ $item->specialoffer_discount }}</td>
                                                <td>
                                                    @haveaccess('open.edit')
                                                    <a href="{{ route('open.edit',$item->id) }}" class="btn btn-info"
                                                        title="Edit Data"><i class="fa fa-pencil"></i> </a>
                                                    @endhaveaccess
                                                    <a href="" class="btn btn-danger" title="Delete Data" id="delete">
                                                        <i class="fa fa-trash"></i></a>
                                                    <a href="" class="btn btn-primary" title="Product Details Data"><i
                                                            class="fa fa-eye"></i> </a>
                                                </td>
                                            </tr>
                                            @endif
                                            @endforeach
                                            @endforeach
                                        </tbody>
                                        <!-- Table Footer Head Begins 
               <tfoot>
               <tr><th rowspan="1" colspan="1">Name</th><th rowspan="1" colspan="1">Position</th><th rowspan="1" colspan="1">Office</th><th rowspan="1" colspan="1">Age</th><th rowspan="1" colspan="1">Start date</th><th rowspan="1" colspan="1">Salary</th></tr>
           </tfoot>

Table Footer Head Ends--- -->


                                    </table>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-sm-12 col-md-5">
                                    <div class="dataTables_info" id="example1_info" role="status" aria-live="polite">
                                        Page</div>
                                </div>
                                <div class="col-sm-12 col-md-7">
                                    <div class="dataTables_paginate paging_simple_numbers" id="example1_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled"
                                                id="example1_previous"><a href="#" aria-controls="example1"
                                                    data-dt-idx="0" tabindex="0" class="page-link">Previous</a></li>
                                            <li class="paginate_button page-item active"><a href="#"
                                                    aria-controls="example1" data-dt-idx="1" tabindex="0"
                                                    class="page-link">1</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="example1"
                                                    data-dt-idx="2" tabindex="0" class="page-link">2</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="example1"
                                                    data-dt-idx="3" tabindex="0" class="page-link">3</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="example1"
                                                    data-dt-idx="4" tabindex="0" class="page-link">4</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="example1"
                                                    data-dt-idx="5" tabindex="0" class="page-link">5</a></li>
                                            <li class="paginate_button page-item "><a href="#" aria-controls="example1"
                                                    data-dt-idx="6" tabindex="0" class="page-link">6</a></li>
                                            <li class="paginate_button page-item next" id="example1_next"><a href="#"
                                                    aria-controls="example1" data-dt-idx="7" tabindex="0"
                                                    class="page-link">Next</a></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
                <!-- /.box-body -->
            </div>
            <!-- /.box -->

            <!-- /.box -->
        </div>
        <!-- /.col -->
    </div>
    <!-- /.row -->
    </section>
    <!-- /.content -->

</div>
</div>





























@endsection