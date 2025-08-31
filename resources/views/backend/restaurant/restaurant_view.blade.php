@extends('admin.admin_master')
@section('admin')
<div class="content-wrapper" style="min-height: 984.547px;">

    <div class="container-full">
        <!-- Content Header (Page header) -->
        <div class="content-header">
            <div class="d-flex align-items-center">
                <div class="mr-auto">
                    <h4 class="page-title">Restaurant Lists</h4>
                    <div class="d-inline-block align-items-center">
                        <!-- Breadcrum - Item
                            <nav>
               <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="#"><i class="mdi mdi-home-outline"></i></a></li>
                <li class="breadcrumb-item" aria-current="page">Tables</li>
                <li class="breadcrumb-item active" aria-current="page">Data Tables</li>
               </ol>
              </nav>
            -->
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content -->

        <div class="col-12">
            <p class="align-right">
                @haveaccess('all.restaurant')
                <button class="btn btn-success"><a href="{{ route('all.restaurant') }}" class="text-white">View All
                        Restaurant </a></button>
                @endhaveaccess
                Hours View </a></button>
                @haveaccess('all.otherview')
                <button class="btn btn-danger"><a href="{{ route('all.otherview') }}" class="text-white">View Delivery
                        Postcode</a></button>
                @endhaveaccess
                <button class="btn btn-success"><a href="" class="text-white">Total Restaurants :
                        {{ count($restaurants) }} </a></button>
            </p>


        </div>



        <div class="col-12 mb-5">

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

                                                <th>S.N.</th>
                                                <th>Merchant Name</th>
                                                <th>Restaurant Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>VAT Number</th>
                                                <th>Category</th>
                                                <th>Address</th>
                                                <th>Image</th>
                                                <th>status</th>
                                                <th width="180px">Action</th>
                                            </tr>
                                        </thead>

                                        <tbody>

                                            @foreach ($restaurants as $item)
                                            <tr role="row" class="odd">
                                                <th scope="row"> {{ $restaurants->firstItem() + $loop->index }}
                                                </th>
                                                <td class="sorting_1">{{ $item->ownername }}</td>
                                                <td>{{ $item->restaurantname }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>{{ $item->phone }}</td>
                                                <td>{{ $item->btw }}</td>
                                                <td>{{ $item->category }}</td>
                                                <td>{{ $item->address }}</td>
                                                <td><img src="{{ asset($item->res_image) }}"
                                                        style="width:80px; height:60px;"> </td>
                                                <td>
                                                    @if ($item->status == 1)
                                                    <span class="badge badge-pill badge-success">Active</span>
                                                    @else
                                                    <span class="badge badge-pill badge-danger">Inactive</span>
                                                    @endif
                                                </td>


                                                <td>
                                                    @haveaccess('restaurant.edit')
                                                    <a href="{{ route('restaurant.edit', $item->id) }}"
                                                        class="btn btn-info" title="Edit Data"><i
                                                            class="fa fa-pencil"></i> </a>
                                                    @endhaveaccess
                                                    @haveaccess('restaurant.delete')
                                                    <a href="{{ route('restaurant.delete', $item->id) }}"
                                                        class="btn btn-danger" title="Delete Data" id="delete">
                                                        <i class="fa fa-trash"></i></a>
                                                    @endhaveaccess
                                                    @haveaccess('restaurant.viewdetails')
                                                    <a href="{{ route('restaurant.viewdetails', $item->id) }}"
                                                        class="btn btn-primary" title="Product Details Data"><i
                                                            class="fa fa-eye"></i> </a>
                                                    @endhaveaccess


                                                    @if ($item->status == 1)
                                                    <a href="" class="btn btn-danger" title="InActive Now"><i
                                                            class="fa fa-arrow-down"></i>
                                                    </a>
                                                    @else
                                                    <a href="" class="btn btn-success" title="Active Now"><i
                                                            class="fa fa-arrow-up"></i> </a>
                                                    @endif
                                                </td>
                                            </tr>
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
                                    <div class="dataTables_info" id="example1_info" role="status" aria-live="polite">{{
                                        $restaurants->links() }}</div>
                                </div>
                                <div class="col-sm-12 col-md-7">
                                    <div class="dataTables_paginate paging_simple_numbers" id="example1_paginate">
                                        <ul class="pagination">
                                            <li class="paginate_button page-item previous disabled"
                                                id="example1_previous"><a href="#" aria-controls="example1"
                                                    data-dt-idx="0" tabindex="0" class="page-link">Previous</a>
                                            </li>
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